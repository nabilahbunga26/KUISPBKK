<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ExpireBookings extends BaseCommand
{
    protected $group = 'Tiketin';
    protected $name = 'tickets:expire';
    protected $description = 'Menutup booking kedaluwarsa dan melepas reservasi tepat satu kali.';

    public function run(array $params)
    {
        $db = db_connect();
        $now = date('Y-m-d H:i:s');
        $bookings = $db->table('bookings')->where('status', 'Pending')->where('expires_at <', $now)->get()->getResultArray();
        $expired = 0;

        foreach ($bookings as $booking) {
            $db->transBegin();
            $items = $db->table('booking_items')->where('booking_id', $booking['id'])->get()->getResultArray();
            foreach ($items as $item) {
                $db->table('ticket_categories')->where('id', $item['ticket_category_id'])
                    ->set('reserved_qty', 'reserved_qty-' . (int) $item['quantity'], false)->update();
            }
            $db->table('bookings')->where('id', $booking['id'])->where('status', 'Pending')
                ->update(['status'=>'Expired','updated_at'=>$now]);
            $db->table('payments')->where('booking_id', $booking['id'])->where('status', 'Pending')
                ->update(['status'=>'Expired']);
            $db->transComplete();
            if ($db->transStatus() !== false) $expired++;
        }

        CLI::write("Booking kedaluwarsa diproses: {$expired}", 'green');
    }
}
