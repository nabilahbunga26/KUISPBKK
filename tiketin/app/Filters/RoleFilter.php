<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $allowed = $arguments ?? [];
        $role = session()->get('role');
        $active = session()->get('active');

        if (!session()->get('logged_in') || $active !== 1) {
            return redirect()->to('/login')->with('error', 'Sesi tidak aktif.');
        }
        if (!in_array($role, $allowed, true)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk membuka halaman ini.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
