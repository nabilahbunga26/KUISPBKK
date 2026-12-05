<?php

namespace App\Controllers;

use App\Libraries\SpreadsheetExport;

class OfficerController extends BaseController
{
    public function dashboard()
    {
        $db = db_connect();
        $id = session()->get('user_id');
        $events = $db->table('events e')
            ->select('e.id,e.title,e.starts_at,e.venue,COUNT(DISTINCT ci.id) AS checkins')
            ->join('event_officers eo', 'eo.event_id=e.id')
            ->join('check_ins ci', 'ci.event_id=e.id AND ci.officer_id=' . (int) $id, 'left')
            ->where('eo.officer_id', $id)->where('eo.status', 1)
            ->groupBy('e.id,e.title,e.starts_at,e.venue')->orderBy('e.starts_at', 'ASC')->get()->getResultArray();
        $eventIds = array_column($events, 'id');
        $totalCheckins = $eventIds
            ? $db->table('check_ins')->where('officer_id', $id)->whereIn('event_id', $eventIds)->countAllResults()
            : 0;
        $recent = $eventIds ? $this->checkInRows($eventIds, $id, 8) : [];

        return view('officer/dashboard', [
            'events' => $events,
            'totalCheckins' => $totalCheckins,
            'eventCount' => count($events),
            'recent' => $recent,
        ]);
    }

    public function checkIn()
    {
        $events = db_connect()->table('events e')->select('e.*')->join('event_officers eo', 'eo.event_id=e.id')
            ->where('eo.officer_id', session()->get('user_id'))->where('eo.status', 1)->orderBy('e.starts_at', 'ASC')->get()->getResultArray();
        return view('officer/check-in', ['events' => $events]);
    }

    public function exportCheckIns()
    {
        $id = session()->get('user_id');
        $assigned = db_connect()->table('event_officers')->select('event_id')->where('officer_id', $id)->where('status', 1)->get()->getResultArray();
        $eventIds = array_column($assigned, 'event_id');
        $rows = $eventIds ? $this->checkInRows($eventIds, $id) : [];
        return SpreadsheetExport::download($this->response, 'tiketin-laporan-check-in-' . date('Ymd-His') . '.xls', 'LAPORAN CHECK-IN PETUGAS', [
            ['title' => 'Waktu Check-in', 'key' => 'checked_at'],
            ['title' => 'Nama Peserta', 'key' => 'attendee_name'],
            ['title' => 'Email Peserta', 'key' => 'attendee_email'],
            ['title' => 'Nama Acara', 'key' => 'event_title'],
            ['title' => 'Kategori Tiket', 'key' => 'category_name_snapshot'],
            ['title' => 'Kode Tiket', 'key' => 'ticket_code'],
            ['title' => 'Kode Booking', 'key' => 'booking_code'],
            ['title' => 'Hasil', 'key' => 'result'],
        ], $rows);
    }

    public function validateTicket()
    {
        $db = db_connect();
        $code = trim((string) $this->request->getPost('ticket_code'));
        $eventId = (int) $this->request->getPost('event_id');
        $ticket = $db->table('e_tickets t')
            ->select('t.*,a.name AS attendee_name,a.email AS attendee_email,bi.category_name_snapshot,b.code AS booking_code,b.customer_id,e.id AS event_id,e.title AS event_title,e.starts_at,e.venue,b.status AS booking_status')
            ->join('attendees a', 'a.id=t.attendee_id')->join('booking_items bi', 'bi.id=a.booking_item_id')
            ->join('bookings b', 'b.id=bi.booking_id')->join('events e', 'e.id=b.event_id')
            ->where('t.ticket_code', $code)->get()->getRowArray();
        if (!$ticket) {
            return redirect()->back()->with('checkin', 'Tiket tidak ditemukan.');
        }
        $assigned = $db->table('event_officers')->where('event_id', $eventId)->where('officer_id', session()->get('user_id'))
            ->where('status', 1)->countAllResults();
        if (!$assigned) {
            return redirect()->back()->with('checkin', 'Officer tidak ditugaskan pada acara ini.');
        }
        if ((int) $ticket['event_id'] !== $eventId) {
            return redirect()->back()->with('checkin', 'Tiket bukan untuk acara ini.');
        }
        if ($ticket['booking_status'] !== 'Paid') {
            return redirect()->back()->with('checkin', 'Pembayaran tiket belum terverifikasi.');
        }
        if ($ticket['status'] === 'Used') {
            return redirect()->back()->with('checkin', 'Tiket sudah digunakan.');
        }
        if ($ticket['status'] === 'Cancelled') {
            return redirect()->back()->with('checkin', 'Tiket dibatalkan.');
        }

        $db->transBegin();
        $db->table('e_tickets')->where('id', $ticket['id'])->where('status', 'Valid')->set('status', 'Used')->update();
        $affected = $db->affectedRows() > 0;
        if ($affected) {
            $db->table('check_ins')->insert([
                'e_ticket_id' => $ticket['id'], 'officer_id' => session()->get('user_id'),
                'event_id' => $eventId, 'result' => 'Accepted', 'checked_at' => date('Y-m-d H:i:s'),
            ]);
        }
        $db->transComplete();
        if ($db->transStatus() === false) {
            return redirect()->back()->with('checkin', 'Check-in gagal disimpan. Silakan coba kembali.');
        }
        if (!$affected) {
            return redirect()->back()->with('checkin', 'Tiket sudah diproses oleh petugas lain.');
        }
        $db->table('activity_logs')->insert([
            'user_id' => session()->get('user_id'), 'action' => 'Check-in tiket diterima',
            'object_type' => 'e_ticket', 'object_id' => $ticket['id'],
            'metadata_safe' => json_encode(['event_id' => $eventId, 'result' => 'Accepted']),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        return redirect()->back()->with('checkin', 'Valid - check-in diterima.')
            ->with('checkin_data', [
                'ticket_code' => $ticket['ticket_code'], 'attendee_name' => $ticket['attendee_name'],
                'attendee_email' => $ticket['attendee_email'], 'category' => $ticket['category_name_snapshot'],
                'event' => $ticket['event_title'], 'venue' => $ticket['venue'], 'booking' => $ticket['booking_code'],
                'checked_at' => date('d M Y, H:i:s'), 'status' => 'Used',
            ]);
    }

    private function checkInRows(array $eventIds, int $officerId, ?int $limit = null): array
    {
        $query = db_connect()->table('check_ins ci')
            ->select('ci.checked_at,ci.result,t.ticket_code,a.name AS attendee_name,a.email AS attendee_email,e.title AS event_title,bi.category_name_snapshot,b.code AS booking_code')
            ->join('e_tickets t', 't.id=ci.e_ticket_id')->join('attendees a', 'a.id=t.attendee_id')
            ->join('booking_items bi', 'bi.id=a.booking_item_id')->join('bookings b', 'b.id=bi.booking_id')
            ->join('events e', 'e.id=ci.event_id')
            ->where('ci.officer_id', $officerId)->whereIn('ci.event_id', $eventIds)
            ->orderBy('ci.checked_at', 'DESC');
        if ($limit !== null) {
            $query->limit($limit);
        }
        return $query->get()->getResultArray();
    }
}
