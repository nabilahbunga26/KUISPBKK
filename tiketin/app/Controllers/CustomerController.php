<?php

namespace App\Controllers;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Output\QRGdImagePNG;

class CustomerController extends BaseController
{
    public function dashboard()
    {
        $db=db_connect(); $id=session()->get('user_id');
        $bookings=$db->table('bookings')->where('customer_id',$id)->orderBy('created_at','DESC')->limit(10)->get()->getResultArray();
        $counts=['Paid'=>0,'Pending'=>0,'Expired'=>0,'Cancelled'=>0];
        $allBookings=$db->table('bookings')->where('customer_id',$id)->get()->getResultArray();
        $spent=0;
        foreach ($allBookings as $b) { if(isset($counts[$b['status']])) $counts[$b['status']]++; if($b['status']==='Paid') $spent+=(int)$b['total']; }
        $notifications=$db->table('activity_logs')->where('user_id',$id)->orderBy('created_at','DESC')->limit(5)->get()->getResultArray();
        $tickets=$db->table('e_tickets t')->select('t.*,e.title AS event_title,e.starts_at,e.venue')
            ->join('attendees a','a.id=t.attendee_id')->join('booking_items bi','bi.id=a.booking_item_id')->join('bookings b','b.id=bi.booking_id')->join('events e','e.id=b.event_id')
            ->where('b.customer_id',$id)->orderBy('e.starts_at','ASC')->limit(4)->get()->getResultArray();
        $upcoming=$db->table('events')->where('status','Published')->where('starts_at >=',date('Y-m-d H:i:s'))->orderBy('starts_at','ASC')->limit(3)->get()->getResultArray();
        return view('customer/dashboard',['bookings'=>$bookings,'counts'=>$counts,'notifications'=>$notifications,'tickets'=>$tickets,'upcoming'=>$upcoming,'spent'=>$spent,'total'=>count($allBookings)]);
    }
    public function bookings() { return $this->dashboard(); }
    public function tickets()
    {
        $db=db_connect(); $id=session()->get('user_id');
        $tickets=$db->table('e_tickets t')->select('t.*, a.name AS attendee_name, a.email, bi.category_name_snapshot, e.title AS event_title,e.starts_at,e.venue,e.address,b.code AS booking_code')
            ->join('attendees a','a.id=t.attendee_id')->join('booking_items bi','bi.id=a.booking_item_id')->join('bookings b','b.id=bi.booking_id')->join('events e','e.id=b.event_id')
            ->where('b.customer_id',$id)->orderBy('t.issued_at','DESC')->get()->getResultArray();
        return view('customer/tickets',['tickets'=>$tickets]);
    }
    public function ticket(string $code)
    {
        $db=db_connect(); $id=session()->get('user_id');
        $ticket=$db->table('e_tickets t')->select('t.*, a.name AS attendee_name, a.email, bi.category_name_snapshot, bi.unit_price_snapshot,e.title AS event_title,e.starts_at,e.ends_at,e.venue,e.address,b.code AS booking_code')
            ->join('attendees a','a.id=t.attendee_id')->join('booking_items bi','bi.id=a.booking_item_id')->join('bookings b','b.id=bi.booking_id')->join('events e','e.id=b.event_id')
            ->where('b.customer_id',$id)->where('t.ticket_code',$code)->get()->getRowArray();
        if(!$ticket) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        return view('customer/ticket-detail',['ticket'=>$ticket]);
    }

    public function ticketQr(string $code)
    {
        $db=db_connect(); $id=session()->get('user_id');
        $ticket=$db->table('e_tickets t')->select('t.ticket_code')->join('attendees a','a.id=t.attendee_id')->join('booking_items bi','bi.id=a.booking_item_id')->join('bookings b','b.id=bi.booking_id')->where('b.customer_id',$id)->where('t.ticket_code',$code)->get()->getRowArray();
        if(!$ticket) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $options=new QROptions([
            'outputInterface'=>QRGdImagePNG::class,
            'eccLevel'=>'H',
            'scale'=>8,
            'outputBase64'=>false,
            'imageTransparent'=>true,
        ]);
        $png=(new QRCode($options))->render(base_url('/customer/tickets/'.$code));
        return $this->response->setHeader('Content-Type','image/png')->setHeader('Cache-Control','private, no-store')->setBody($png);
    }
}
