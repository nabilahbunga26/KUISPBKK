<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function processLogin()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = (new UserModel())->findByEmailWithRole(strtolower(trim((string) $this->request->getPost('email'))));
        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }
        if ((int) $user['status'] !== 1) {
            return redirect()->back()->with('error', 'Akun tidak aktif.');
        }

        session()->regenerate(true);
        session()->set([
            'logged_in' => true,
            'user_id' => (int) $user['id'],
            'name' => $user['name'],
            'role' => $user['role_name'],
            'active' => (int) $user['status'],
        ]);

        return redirect()->to(match ($user['role_name']) {
            'admin' => '/admin/dashboard',
            'organizer' => '/organizer/dashboard',
            'officer' => '/officer/dashboard',
            default => '/customer/dashboard',
        });
    }

    public function processRegister()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $customerRole = $db->table('roles')->where('name', 'customer')->get()->getRowArray();
        $db->table('users')->insert([
            'role_id' => $customerRole['id'],
            'name' => trim((string) $this->request->getPost('name')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'phone' => null,
            'status' => 1,
        ]);

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Anda telah keluar.');
    }
}
