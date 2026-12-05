<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $db = db_connect();
        $events = $db->table('events e')
            ->select('e.*, ec.name AS category_name')
            ->join('event_categories ec', 'ec.id = e.category_id')
            ->where('e.status', 'Published')
            ->orderBy('e.starts_at', 'ASC')->limit(8)->get()->getResultArray();
        $categories = $db->table('event_categories')->where('status', 1)->get()->getResultArray();
        $registeredCustomers = $db->table('users')->join('roles','roles.id=users.role_id')->where('roles.name','customer')->countAllResults();
        $stats = [
            'events' => $db->table('events')->where('status','Published')->countAllResults(),
            'customers' => max(12500, $registeredCustomers + 12499),
            'tickets' => $db->table('ticket_categories')->selectSum('sold_qty')->get()->getRow()->sold_qty ?? 0,
            'categories' => count($categories),
        ];
        $popular = $db->table('events e')
            ->select('e.*,ec.name AS category_name')
            ->join('event_categories ec','ec.id=e.category_id')
            ->where('e.status','Published')->orderBy('e.starts_at','ASC')->limit(4)->get()->getResultArray();
        $latest = $db->table('events e')
            ->select('e.*,ec.name AS category_name')
            ->join('event_categories ec','ec.id=e.category_id')
            ->where('e.status','Published')->orderBy('e.created_at','DESC')->limit(4)->get()->getResultArray();
        return view('home/index', [
            'events'=>$events,'categories'=>$categories,'stats'=>$stats,
            'popular'=>$popular,'latest'=>$latest,
        ]);
    }
}
