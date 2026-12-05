<?php

namespace App\Controllers;

use App\Libraries\SpreadsheetExport;

class AdminController extends BaseController
{
    public function dashboard()
    {
        $db = db_connect();
        $events = $db->table('events')->orderBy('starts_at', 'ASC')->get()->getResultArray();
        $ticketRows = $db->table('ticket_categories')->get()->getResultArray();
        $sold = 0;
        $available = 0;
        foreach ($ticketRows as $row) {
            $sold += (int) $row['sold_qty'];
            $available += (int) $row['quota'] - (int) $row['reserved_qty'] - (int) $row['sold_qty'];
        }
        $paid = $db->table('bookings')->where('status', 'Paid')->selectSum('total', 'total')->get()->getRowArray();
        $notifications = $db->table('activity_logs')->orderBy('created_at', 'DESC')->limit(5)->get()->getResultArray();
        $upcoming = array_values(array_filter($events, static fn ($event) => strtotime($event['starts_at']) >= time()));
        $roles = $db->table('users u')->select('r.name,COUNT(u.id) AS total')->join('roles r', 'r.id=u.role_id')
            ->where('u.status', 1)->groupBy('r.name')->get()->getResultArray();
        $roleCounts = array_column($roles, 'total', 'name');

        return view('management/dashboard', [
            'events' => $events,
            'tickets' => [
                'sold' => $sold,
                'available' => max(0, $available),
                'revenue' => (int) ($paid['total'] ?? 0),
            ],
            'role' => 'admin',
            'users' => (int) ($roleCounts['customer'] ?? 0),
            'organizers' => (int) ($roleCounts['organizer'] ?? 0),
            'officers' => (int) ($roleCounts['officer'] ?? 0),
            'pending' => $db->table('bookings')->where('status', 'Pending')->countAllResults(),
            'drafts' => $db->table('events')->where('status', 'Draft')->countAllResults(),
            'checkins' => $db->table('check_ins')->countAllResults(),
            'notifications' => $notifications,
            'upcoming' => array_slice($upcoming, 0, 5),
        ]);
    }

    public function users()
    {
        $db = db_connect();
        $search = trim((string) $this->request->getGet('q'));
        $query = $db->table('users u')
            ->select('u.id,u.name,u.email,r.name AS role_name,u.status')
            ->join('roles r', 'r.id=u.role_id')
            ->orderBy('r.name', 'ASC')->orderBy('u.name', 'ASC');
        if ($search !== '') {
            $query->groupStart()->like('u.name', $search)->orLike('u.email', $search)->orLike('r.name', $search)->groupEnd();
        }
        return view('management/users', ['users' => $query->get()->getResultArray(), 'search' => $search]);
    }

    public function updateUserStatus(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Status akun admin yang sedang digunakan tidak dapat diubah.');
        }

        $db = db_connect();
        $user = $db->table('users')->where('id', $id)->get()->getRowArray();
        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $newStatus = (int) !$user['status'];
        $db->table('users')->where('id', $id)->update(['status' => $newStatus]);
        $db->table('activity_logs')->insert([
            'user_id' => session()->get('user_id'),
            'action' => $newStatus ? 'Akun pengguna diaktifkan' : 'Akun pengguna dinonaktifkan',
            'object_type' => 'user',
            'object_id' => $id,
            'metadata_safe' => json_encode(['email' => $user['email'], 'status' => $newStatus]),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        return redirect()->to('/admin/users')->with('success', 'Status akun berhasil diperbarui.');
    }

    public function events()
    {
        $db = db_connect();
        $search = trim((string) $this->request->getGet('q'));
        $query = $db->table('events e')
            ->select('e.id,e.title,e.status,e.venue,e.starts_at,ec.name AS category_name,u.name AS organizer_name')
            ->join('event_categories ec', 'ec.id=e.category_id')
            ->join('users u', 'u.id=e.organizer_id')
            ->orderBy('e.starts_at', 'DESC');
        if ($search !== '') {
            $query->groupStart()->like('e.title', $search)->orLike('ec.name', $search)->orLike('u.name', $search)->groupEnd();
        }
        return view('management/admin-events', ['events' => $query->get()->getResultArray(), 'search' => $search]);
    }

    public function updateEventStatus(int $id)
    {
        $status = (string) $this->request->getPost('status');
        if (!in_array($status, ['Draft', 'Published'], true)) {
            return redirect()->back()->with('error', 'Status acara tidak valid.');
        }

        $db = db_connect();
        $event = $db->table('events')->where('id', $id)->get()->getRowArray();
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if ($status === 'Published') {
            $hasActiveTicket = $db->table('ticket_categories')->where('event_id', $id)->where('status', 1)->countAllResults();
            if (!$hasActiveTicket) {
                return redirect()->back()->with('error', 'Acara belum dapat dipublikasikan karena belum memiliki kategori tiket aktif.');
            }
        }

        $db->table('events')->where('id', $id)->update(['status' => $status, 'updated_at' => date('Y-m-d H:i:s')]);
        $db->table('activity_logs')->insert([
            'user_id' => session()->get('user_id'),
            'action' => 'Status acara diubah menjadi ' . $status,
            'object_type' => 'event',
            'object_id' => $id,
            'metadata_safe' => json_encode(['title' => $event['title'], 'status' => $status]),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        return redirect()->to('/admin/events')->with('success', 'Status acara berhasil diperbarui.');
    }

    public function reports()
    {
        $status = $this->request->getGet('status');
        $status = is_string($status) && in_array($status, ['Pending', 'Paid', 'Expired', 'Cancelled'], true) ? $status : '';
        $rows = $this->reportRows($status);
        $totals = ['rows' => count($rows), 'paid' => 0, 'pending' => 0, 'revenue' => 0];
        foreach ($rows as $row) {
            if ($row['status'] === 'Paid') {
                $totals['paid']++;
                $totals['revenue'] += (int) $row['total'];
            } elseif ($row['status'] === 'Pending') {
                $totals['pending']++;
            }
        }
        return view('management/reports', ['rows' => $rows, 'totals' => $totals, 'status' => $status]);
    }

    public function exportReports()
    {
        $status = $this->request->getGet('status');
        $status = is_string($status) && in_array($status, ['Pending', 'Paid', 'Expired', 'Cancelled'], true) ? $status : '';
        $rows = $this->reportRows($status);
        return SpreadsheetExport::download($this->response, 'tiketin-laporan-transaksi-' . date('Ymd-His') . '.xls', 'LAPORAN TRANSAKSI TIKETIN', [
            ['title' => 'Kode Booking', 'key' => 'code'],
            ['title' => 'Nama Acara', 'key' => 'event_title'],
            ['title' => 'Customer', 'key' => 'customer_name'],
            ['title' => 'Email Customer', 'key' => 'email'],
            ['title' => 'Status', 'key' => 'status'],
            ['title' => 'Subtotal (Rp)', 'key' => 'subtotal', 'type' => 'number'],
            ['title' => 'Biaya (Rp)', 'key' => 'fee', 'type' => 'number'],
            ['title' => 'Pajak (Rp)', 'key' => 'tax', 'type' => 'number'],
            ['title' => 'Diskon (Rp)', 'key' => 'discount', 'type' => 'number'],
            ['title' => 'Total (Rp)', 'key' => 'total', 'type' => 'number'],
            ['title' => 'Metode Pembayaran', 'key' => 'payment_name'],
            ['title' => 'Tanggal Booking', 'key' => 'created_at'],
        ], $rows);
    }

    private function reportRows(string $status = ''): array
    {
        $query = db_connect()->table('bookings b')
            ->select('b.code,b.status,b.subtotal,b.fee,b.tax,b.discount,b.total,b.created_at,e.title AS event_title,u.name AS customer_name,u.email,p.payment_name')
            ->join('events e', 'e.id=b.event_id')
            ->join('users u', 'u.id=b.customer_id')
            ->join('payments p', 'p.booking_id=b.id', 'left')
            ->orderBy('b.created_at', 'DESC');
        if (in_array($status, ['Pending', 'Paid', 'Expired', 'Cancelled'], true)) {
            $query->where('b.status', $status);
        }
        return $query->get()->getResultArray();
    }
}
