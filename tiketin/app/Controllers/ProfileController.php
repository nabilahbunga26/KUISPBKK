<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $user = $db->table('users u')->select('u.*,r.name AS role_name')
            ->join('roles r', 'r.id=u.role_id')->where('u.id', session()->get('user_id'))->get()->getRowArray();
        if (!$user) {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Akun tidak ditemukan. Silakan masuk kembali.');
        }

        return view('account/profile', [
            'user' => $user,
            'stats' => $this->profileStats($user),
        ]);
    }

    public function avatar(string $filename)
    {
        if (!preg_match('/^avatar_' . (int) session()->get('user_id') . '_[a-f0-9]{24}\.(jpg|png|webp)$/', $filename)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $user = db_connect()->table('users')->select('avatar')->where('id', session()->get('user_id'))->get()->getRowArray();
        if (!$user || $user['avatar'] !== $filename) {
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
            ->setHeader('Cache-Control', 'private, max-age=3600')
            ->setBody((string) file_get_contents($path));
    }

    public function update()
    {
        $id = (int) session()->get('user_id');
        $name = trim((string) $this->request->getPost('name'));
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $phone = trim((string) $this->request->getPost('phone'));
        $user = (new UserModel())->find($id);
        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[150]|is_unique[users.email,id,' . $id . ']',
            'phone' => 'permit_empty|max_length[30]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->to('/profile')->withInput()->with('errors', $this->validator->getErrors());
        }

        $avatarPath = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'avatars';
        if (!is_dir($avatarPath) && !mkdir($avatarPath, 0755, true) && !is_dir($avatarPath)) {
            log_message('error', 'Could not create avatar upload directory: {path}', ['path' => $avatarPath]);
            return redirect()->to('/profile')->withInput()->with('error', 'Penyimpanan foto profil belum tersedia. Silakan hubungi admin.');
        }

        $file = $this->request->getFile('avatar');
        $avatar = $user['avatar'] ?? null;
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid()) {
                return redirect()->to('/profile')->withInput()->with('error', 'Foto profil gagal diunggah. Silakan pilih ulang file gambar.');
            }
            if ($file->getSize() > 3 * 1024 * 1024) {
                return redirect()->to('/profile')->withInput()->with('error', 'Ukuran foto profil maksimal 3 MB.');
            }

            $mimeExtensions = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];
            $extension = $mimeExtensions[$file->getMimeType()] ?? null;
            if ($extension === null) {
                return redirect()->to('/profile')->withInput()->with('error', 'Foto harus berformat JPG, PNG, atau WEBP.');
            }

            $filename = 'avatar_' . $id . '_' . bin2hex(random_bytes(12)) . '.' . $extension;
            if (!$file->move($avatarPath, $filename)) {
                log_message('error', 'Could not save profile avatar for user {userId}', ['userId' => $id]);
                return redirect()->to('/profile')->withInput()->with('error', 'Foto profil gagal disimpan. Silakan coba kembali.');
            }
            $avatar = $filename;
        }

        $db = db_connect();
        $updated = $db->table('users')->where('id', $id)->update([
            'name' => $name,
            'email' => $email,
            'phone' => $phone !== '' ? $phone : null,
            'avatar' => $avatar,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        if (!$updated && $db->error()['code'] !== 0) {
            log_message('error', 'Could not update profile for user {userId}: {error}', [
                'userId' => $id,
                'error' => $db->error()['message'],
            ]);
            return redirect()->to('/profile')->withInput()->with('error', 'Profil gagal diperbarui. Silakan coba kembali.');
        }

        session()->set('name', $name);
        return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword()
    {
        $id = (int) session()->get('user_id');
        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[8]|max_length[72]',
            'new_password_confirm' => 'required|matches[new_password]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->to('/profile')->with('password_errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $user = $db->table('users')->where('id', $id)->get()->getRowArray();
        if (!$user || !password_verify((string) $this->request->getPost('current_password'), $user['password_hash'])) {
            return redirect()->to('/profile')->with('password_error', 'Password saat ini tidak sesuai.');
        }
        if (password_verify((string) $this->request->getPost('new_password'), $user['password_hash'])) {
            return redirect()->to('/profile')->with('password_error', 'Password baru harus berbeda dari password saat ini.');
        }

        $updated = $db->table('users')->where('id', $id)->update([
            'password_hash' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        if (!$updated) {
            log_message('error', 'Could not update password for user {userId}', ['userId' => $id]);
            return redirect()->to('/profile')->with('password_error', 'Password gagal diperbarui. Silakan coba kembali.');
        }
        return redirect()->to('/profile')->with('success', 'Password berhasil diperbarui.');
    }

    private function profileStats(array $user): array
    {
        $db = db_connect();
        $id = (int) $user['id'];
        return match ($user['role_name']) {
            'customer' => [
                ['label' => 'Pemesanan', 'value' => $db->table('bookings')->where('customer_id', $id)->countAllResults(), 'icon' => 'bi-receipt'],
                ['label' => 'Tiket diterbitkan', 'value' => $db->table('e_tickets t')->join('attendees a', 'a.id=t.attendee_id')
                    ->join('booking_items bi', 'bi.id=a.booking_item_id')->join('bookings b', 'b.id=bi.booking_id')
                    ->where('b.customer_id', $id)->countAllResults(), 'icon' => 'bi-ticket-perforated'],
                ['label' => 'Bantuan aktif', 'value' => $db->table('support_conversations')->where('customer_id', $id)->where('status', 'Open')->countAllResults(), 'icon' => 'bi-chat-dots'],
            ],
            'organizer' => [
                ['label' => 'Acara dikelola', 'value' => $db->table('events')->where('organizer_id', $id)->countAllResults(), 'icon' => 'bi-calendar-event'],
                ['label' => 'Tiket terjual', 'value' => $db->table('ticket_categories tc')->join('events e', 'e.id=tc.event_id')
                    ->selectSum('tc.sold_qty', 'sold_qty')->where('e.organizer_id', $id)->get()->getRow()->sold_qty ?? 0, 'icon' => 'bi-ticket-perforated'],
                ['label' => 'Pemesanan', 'value' => $db->table('bookings b')->join('events e', 'e.id=b.event_id')
                    ->where('e.organizer_id', $id)->countAllResults(), 'icon' => 'bi-receipt'],
            ],
            'officer' => [
                ['label' => 'Acara ditugaskan', 'value' => $db->table('event_officers')->where('officer_id', $id)->where('status', 1)->countAllResults(), 'icon' => 'bi-calendar-check'],
                ['label' => 'Check-in diproses', 'value' => $db->table('check_ins')->where('officer_id', $id)->countAllResults(), 'icon' => 'bi-person-check'],
                ['label' => 'Bantuan aktif', 'value' => $db->table('support_conversations')->where('assigned_role', 'officer')->where('status', 'Open')->countAllResults(), 'icon' => 'bi-chat-dots'],
            ],
            default => [
                ['label' => 'Pengguna aktif', 'value' => $db->table('users')->where('status', 1)->countAllResults(), 'icon' => 'bi-people'],
                ['label' => 'Acara di platform', 'value' => $db->table('events')->countAllResults(), 'icon' => 'bi-calendar-event'],
                ['label' => 'Percakapan bantuan', 'value' => $db->table('support_conversations')->countAllResults(), 'icon' => 'bi-chat-dots'],
            ],
        };
    }
}
