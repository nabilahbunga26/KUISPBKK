<?php

namespace App\Controllers;

class EventController extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $builder = $db->table('events e')
            ->select('e.*, ec.name AS category_name')
            ->join('event_categories ec', 'ec.id = e.category_id')
            ->where('e.status', 'Published');
        $search = trim((string) $this->request->getGet('q'));
        $category = trim((string) $this->request->getGet('category'));
        $location = trim((string) $this->request->getGet('location'));
        if ($search !== '') $builder->groupStart()->like('e.title', $search)->orLike('e.venue', $search)->groupEnd();
        if ($category !== '') $builder->where('ec.name', $category);
        if ($location !== '') $builder->like('e.address', $location);
        $events = $builder->orderBy('e.starts_at')->get()->getResultArray();
        $categories = $db->table('event_categories')->where('status', 1)->get()->getResultArray();
        return view('events/index', ['events'=>$events,'categories'=>$categories]);
    }

    public function show(string $slug)
    {
        $db = db_connect();
        $event = $db->table('events e')->select('e.*, ec.name AS category_name, u.id AS organizer_id, u.name AS organizer_name')
            ->join('event_categories ec','ec.id=e.category_id')->join('users u','u.id=e.organizer_id')
            ->where('e.slug',$slug)->where('e.status','Published')->get()->getRowArray();
        if (!$event) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $tickets = $db->table('ticket_categories')->where('event_id',$event['id'])->where('status',1)->get()->getResultArray();
        return view('events/detail',['event'=>$event,'tickets'=>$tickets]);
    }
}
