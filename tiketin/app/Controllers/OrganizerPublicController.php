<?php

namespace App\Controllers;

class OrganizerPublicController extends BaseController
{
    public function show(int $id)
    {
        $db = db_connect();
        $organizer = $db->table('users u')
            ->select('u.id,u.name,u.email,u.avatar,u.created_at,r.name AS role_name')
            ->join('roles r','r.id=u.role_id')
            ->where('u.id',$id)->where('r.name','organizer')->where('u.status',1)
            ->get()->getRowArray();
        if (!$organizer) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $events = $db->table('events e')
            ->select('e.*,ec.name AS category_name')
            ->join('event_categories ec','ec.id=e.category_id')
            ->where('e.organizer_id',$id)->where('e.status','Published')
            ->orderBy('e.starts_at','ASC')->get()->getResultArray();

        $stats = [
            'events'=>count($events),
            'categories'=>count(array_unique(array_column($events,'category_name'))),
            'membersince'=>date('Y',strtotime($organizer['created_at'])),
        ];
        return view('events/organizer-profile',['organizer'=>$organizer,'events'=>$events,'stats'=>$stats]);
    }

    public function avatar(int $id)
    {
        $organizer = db_connect()->table('users u')
            ->select('u.avatar')
            ->join('roles r', 'r.id=u.role_id')
            ->where('u.id', $id)->where('u.status', 1)->where('r.name', 'organizer')
            ->get()->getRowArray();
        if (!$organizer || empty($organizer['avatar'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $filename = $organizer['avatar'];
        if (!preg_match('/^avatar_' . $id . '_[a-f0-9]{24}\.(jpg|png|webp)$/', $filename)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $path = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'avatars' . DIRECTORY_SEPARATOR . $filename;
        if (!is_file($path)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $mime = match (pathinfo($filename, PATHINFO_EXTENSION)) {
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
        };
        return $this->response->setHeader('Content-Type', $mime)
            ->setHeader('Cache-Control', 'public, max-age=3600')
            ->setBody((string) file_get_contents($path));
    }
}
