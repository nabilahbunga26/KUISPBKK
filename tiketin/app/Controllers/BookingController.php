<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class BookingController extends BaseController
{
    public function store()
    {
        $db = db_connect();
        $ticketCategoryId = (int) $this->request->getPost('ticket_category_id');
        $quantity = (int) $this->request->getPost('quantity');
        $eventId = (int) $this->request->getPost('event_id');

        if ($quantity < 1 || $quantity > 5) {
            return redirect()->back()->with('error', 'Jumlah tiket harus antara 1 sampai 5.');
        }

        $db->transBegin();
        $ticket = $db->table('ticket_categories')->where('id', $ticketCategoryId)->where('event_id', $eventId)->get()->getRowArray();
        if (!$ticket || (int) $ticket['status'] !== 1) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Kategori tiket tidak tersedia.');
        }
        if ($quantity > (int) $ticket['max_per_order']) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Jumlah melebihi batas pembelian kategori ini.');
        }
        $available = (int) $ticket['quota'] - (int) $ticket['reserved_qty'] - (int) $ticket['sold_qty'];
        if ($available < $quantity) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Stok berubah. Sisa tiket tidak mencukupi.');
        }

        $subtotal = (int) $ticket['price'] * $quantity;
        $fee = 5000;
        $total = $subtotal + $fee;
        $code = 'TKT-' . strtoupper(bin2hex(random_bytes(4)));
        $now = date('Y-m-d H:i:s');
        $expires = date('Y-m-d H:i:s', strtotime('+15 minutes'));

        $db->table('ticket_categories')->where('id', $ticketCategoryId)->set('reserved_qty', 'reserved_qty + ' . $quantity, false)->update();
        $db->table('bookings')->insert([
            'code'=>$code,'customer_id'=>session()->get('user_id'),'event_id'=>$eventId,'status'=>'Pending',
            'subtotal'=>$subtotal,'fee'=>$fee,'tax'=>0,'discount'=>0,'total'=>$total,'expires_at'=>$expires,'created_at'=>$now,'updated_at'=>$now,
        ]);
        $bookingId = $db->insertID();
        $db->table('booking_items')->insert([
            'booking_id'=>$bookingId,'ticket_category_id'=>$ticketCategoryId,'category_name_snapshot'=>$ticket['name'],
            'unit_price_snapshot'=>$ticket['price'],'quantity'=>$quantity,'subtotal'=>$subtotal,
        ]);
        $itemId = $db->insertID();
        $customer = $db->table('users')->where('id', session()->get('user_id'))->get()->getRowArray();
        for ($i = 0; $i < $quantity; $i++) {
            $db->table('attendees')->insert(['booking_item_id'=>$itemId,'name'=>$customer['name'],'email'=>$customer['email']]);
        }
        $db->table('payments')->insert(['booking_id'=>$bookingId,'provider'=>'demo','provider_reference'=>'DEMO-'.$code,'amount'=>$total,'status'=>'Pending','created_at'=>$now]);

        if ($db->transStatus() === false) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Pemesanan gagal. Silakan coba lagi.');
        }
        $db->transCommit();
        return redirect()->to('/customer/bookings')->with('success', 'Booking berhasil dibuat dengan kode '.$code.'. Batas pembayaran 15 menit.');
    }
}
