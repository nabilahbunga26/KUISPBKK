<?php

namespace App\Controllers;

use App\Libraries\SpreadsheetExport;

class OrganizerController extends BaseController
{
    public function dashboard()
    {
        $db = db_connect();
        $id = session()->get('user_id');
        $events = $db->table('events')->where('organizer_id', $id)->orderBy('starts_at', 'ASC')->get()->getResultArray();
        $ids = array_column($events, 'id');
        $tickets = ['sold' => 0, 'available' => 0, 'revenue' => 0];
        if ($ids) {
            $rows = $db->table('ticket_categories')->whereIn('event_id', $ids)->get()->getResultArray();
            foreach ($rows as $row) {
                $tickets['sold'] += (int) $row['sold_qty'];
                $tickets['available'] += (int) $row['quota'] - (int) $row['reserved_qty'] - (int) $row['sold_qty'];
            }
            $bookings = $db->table('bookings')->select('status,total,created_at')->whereIn('event_id', $ids)->get()->getResultArray();
            foreach ($bookings as $booking) {
                if ($booking['status'] === 'Paid') {
                    $tickets['revenue'] += (int) $booking['total'];
                }
            }
        } else {
            $bookings = [];
        }
        $pending = $db->table('bookings')->whereIn('event_id', $ids ?: [0])->where('status', 'Pending')->countAllResults();
        $checkins = $db->table('check_ins')->whereIn('event_id', $ids ?: [0])->countAllResults();
        $notifications = $db->table('activity_logs')->where('user_id', $id)->orderBy('created_at', 'DESC')->limit(5)->get()->getResultArray();
        $upcoming = array_values(array_filter($events, static fn ($event) => strtotime($event['starts_at']) >= time()));

        return view('management/dashboard', [
            'events' => $events, 'tickets' => $tickets, 'role' => 'organizer', 'pending' => $pending,
            'checkins' => $checkins, 'notifications' => $notifications, 'upcoming' => array_slice($upcoming, 0, 4),
            'bookings' => $bookings,
        ]);
    }

    public function events()
    {
        $events = db_connect()->table('events')->where('organizer_id', session()->get('user_id'))
            ->orderBy('starts_at', 'DESC')->get()->getResultArray();
        return view('management/events', ['events' => $events]);
    }

    public function createEvent()
    {
        $categories = db_connect()->table('event_categories')->where('status', 1)->get()->getResultArray();
        return view('management/event-create', ['categories' => $categories]);
    }

    public function storeEvent()
    {
        $rules = [
            'title' => 'required|min_length[5]|max_length[180]',
            'category_id' => 'required|integer',
            'starts_at' => 'required',
            'ends_at' => 'permit_empty',
            'venue' => 'required|min_length[3]|max_length[180]',
            'address' => 'permit_empty|max_length[255]',
            'description' => 'required|min_length[20]',
            'ticket_name' => 'required|min_length[2]|max_length[100]',
            'ticket_price' => 'required|integer|greater_than[0]',
            'ticket_quota' => 'required|integer|greater_than[0]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title = trim((string) $this->request->getPost('title'));
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', iconv('UTF-8', 'ASCII//TRANSLIT', $title)), '-')) . '-' . bin2hex(random_bytes(3));
        $db = db_connect();
        $categoryId = (int) $this->request->getPost('category_id');
        if (!$db->table('event_categories')->where('id', $categoryId)->where('status', 1)->countAllResults()) {
            return redirect()->back()->withInput()->with('error', 'Kategori acara tidak tersedia.');
        }

        $startsAt = str_replace('T', ' ', (string) $this->request->getPost('starts_at')) . ':00';
        $endsInput = (string) $this->request->getPost('ends_at');
        $endsAt = $endsInput !== '' ? str_replace('T', ' ', $endsInput) . ':00' : null;
        if ($endsAt !== null && strtotime($endsAt) <= strtotime($startsAt)) {
            return redirect()->back()->withInput()->with('error', 'Waktu selesai harus setelah waktu mulai.');
        }

        $db->transBegin();
        $db->table('events')->insert([
            'organizer_id' => session()->get('user_id'), 'category_id' => $categoryId, 'title' => $title, 'slug' => $slug,
            'description' => trim((string) $this->request->getPost('description')), 'starts_at' => $startsAt, 'ends_at' => $endsAt,
            'venue' => trim((string) $this->request->getPost('venue')), 'address' => trim((string) $this->request->getPost('address')),
            'timezone' => 'Asia/Jakarta', 'status' => 'Draft', 'created_at' => date('Y-m-d H:i:s'),
        ]);
        $eventId = $db->insertID();
        $db->table('ticket_categories')->insert([
            'event_id' => $eventId, 'name' => trim((string) $this->request->getPost('ticket_name')),
            'description' => 'Tiket masuk acara', 'price' => (int) $this->request->getPost('ticket_price'),
            'quota' => (int) $this->request->getPost('ticket_quota'), 'reserved_qty' => 0, 'sold_qty' => 0,
            'max_per_order' => 5, 'sale_start' => date('Y-m-d H:i:s'), 'sale_end' => $startsAt, 'status' => 1,
        ]);
        if ($db->transStatus() === false) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Acara dan tiket gagal disimpan. Silakan coba kembali.');
        }
        $db->transCommit();
        return redirect()->to('/organizer/events')->with('success', 'Acara berhasil dibuat sebagai Draft beserta kategori tiket.');
    }

    public function bookings()
    {
        return view('management/bookings', ['rows' => $this->bookingRows()]);
    }

    public function attendees()
    {
        return view('management/attendees', ['rows' => $this->attendeeRows()]);
    }

    public function ticketCategories()
    {
        return view('management/tickets', ['rows' => $this->ticketRows()]);
    }

    public function exportBookings()
    {
        return SpreadsheetExport::download($this->response, 'tiketin-pemesanan-organizer-' . date('Ymd-His') . '.xls', 'LAPORAN PEMESANAN ORGANIZER', [
            ['title' => 'Kode Booking', 'key' => 'code'], ['title' => 'Nama Acara', 'key' => 'event_title'],
            ['title' => 'Nama Customer', 'key' => 'customer_name'], ['title' => 'Email', 'key' => 'email'],
            ['title' => 'Status', 'key' => 'status'], ['title' => 'Total (Rp)', 'key' => 'total', 'type' => 'number'],
            ['title' => 'Tanggal', 'key' => 'created_at'],
        ], $this->bookingRows());
    }

    public function exportAttendees()
    {
        return SpreadsheetExport::download($this->response, 'tiketin-peserta-organizer-' . date('Ymd-His') . '.xls', 'LAPORAN PESERTA ORGANIZER', [
            ['title' => 'Nama Peserta', 'key' => 'name'], ['title' => 'Email', 'key' => 'email'],
            ['title' => 'Nama Acara', 'key' => 'event_title'], ['title' => 'Kategori Tiket', 'key' => 'category_name_snapshot'],
            ['title' => 'Kode Booking', 'key' => 'code'], ['title' => 'Status Booking', 'key' => 'status'],
        ], $this->attendeeRows());
    }

    public function exportTickets()
    {
        return SpreadsheetExport::download($this->response, 'tiketin-inventori-tiket-' . date('Ymd-His') . '.xls', 'LAPORAN INVENTORI TIKET ORGANIZER', [
            ['title' => 'Nama Acara', 'key' => 'event_title'], ['title' => 'Kategori', 'key' => 'name'],
            ['title' => 'Harga (Rp)', 'key' => 'price', 'type' => 'number'], ['title' => 'Kuota', 'key' => 'quota', 'type' => 'number'],
            ['title' => 'Dipesan', 'key' => 'reserved_qty', 'type' => 'number'], ['title' => 'Terjual', 'key' => 'sold_qty', 'type' => 'number'],
            ['title' => 'Sisa Kuota', 'key' => 'remaining', 'type' => 'number'], ['title' => 'Status', 'key' => 'status_label'],
        ], $this->ticketRows());
    }

    private function organizerEventIds(): array
    {
        $rows = db_connect()->table('events')->select('id')->where('organizer_id', session()->get('user_id'))->get()->getResultArray();
        return array_column($rows, 'id');
    }

    private function bookingRows(): array
    {
        $ids = $this->organizerEventIds();
        if (!$ids) {
            return [];
        }
        return db_connect()->table('bookings b')->select('b.*,e.title AS event_title,u.name AS customer_name,u.email')
            ->join('events e', 'e.id=b.event_id')->join('users u', 'u.id=b.customer_id')
            ->whereIn('b.event_id', $ids)->orderBy('b.created_at', 'DESC')->get()->getResultArray();
    }

    private function attendeeRows(): array
    {
        $ids = $this->organizerEventIds();
        if (!$ids) {
            return [];
        }
        return db_connect()->table('attendees a')->select('a.name,a.email,b.code,bi.category_name_snapshot,e.title AS event_title,b.status')
            ->join('booking_items bi', 'bi.id=a.booking_item_id')->join('bookings b', 'b.id=bi.booking_id')->join('events e', 'e.id=b.event_id')
            ->whereIn('b.event_id', $ids)->orderBy('b.created_at', 'DESC')->get()->getResultArray();
    }

    private function ticketRows(): array
    {
        $rows = db_connect()->table('ticket_categories tc')->select('tc.*,e.title AS event_title')
            ->join('events e', 'e.id=tc.event_id')->where('e.organizer_id', session()->get('user_id'))->get()->getResultArray();
        foreach ($rows as &$row) {
            $row['remaining'] = max(0, (int) $row['quota'] - (int) $row['reserved_qty'] - (int) $row['sold_qty']);
            $row['status_label'] = $row['status'] ? 'Aktif' : 'Nonaktif';
        }
        unset($row);
        return $rows;
    }
}
