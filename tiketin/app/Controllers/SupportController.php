<?php

namespace App\Controllers;

class SupportController extends BaseController
{
    public function index()
    {
        $role = (string) session()->get('role');
        if (!in_array($role, ['customer', 'admin', 'officer'], true)) {
            return redirect()->to($this->dashboardPath($role))->with('error', 'Pusat bantuan tersedia untuk customer dan tim layanan.');
        }

        $db = db_connect();
        $builder = $db->table('support_conversations c')
            ->select('c.*,u.name AS customer_name,u.email AS customer_email')
            ->join('users u', 'u.id=c.customer_id')
            ->orderBy('c.updated_at', 'DESC');
        if ($role === 'customer') {
            $builder->where('c.customer_id', session()->get('user_id'));
        } elseif ($role === 'officer') {
            $builder->where('c.assigned_role', 'officer');
        }
        $conversations = $builder->get()->getResultArray();
        foreach ($conversations as &$conversation) {
            $conversation['last_message'] = $db->table('support_messages')
                ->where('conversation_id', $conversation['id'])->orderBy('id', 'DESC')->get(1)->getRowArray();
            $unread = $db->table('support_messages')->where('conversation_id', $conversation['id'])
                ->where('sender_id !=', session()->get('user_id'))->where('read_at', null)->countAllResults();
            $conversation['unread'] = $unread;
        }
        unset($conversation);

        return view('support/index', [
            'conversations' => $conversations,
            'role' => $role,
        ]);
    }

    public function create()
    {
        if (session()->get('role') !== 'customer') {
            return redirect()->to('/support')->with('error', 'Hanya customer yang dapat membuat permintaan bantuan baru.');
        }
        $rules = [
            'subject' => 'required|min_length[4]|max_length[120]',
            'message' => 'required|min_length[3]|max_length[3000]',
            'team' => 'required|in_list[admin,officer]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->to('/support')->withInput()->with('errors', $this->validator->getErrors());
        }
        $subject = trim((string) $this->request->getPost('subject'));
        $message = trim((string) $this->request->getPost('message'));
        if ($subject === '' || $message === '') {
            return redirect()->to('/support')->withInput()->with('error', 'Topik dan pesan tidak boleh kosong.');
        }

        $db = db_connect();
        $now = date('Y-m-d H:i:s');
        $db->transBegin();
        $db->table('support_conversations')->insert([
            'customer_id' => session()->get('user_id'),
            'assigned_role' => $this->request->getPost('team'),
            'subject' => $subject,
            'status' => 'Open',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $conversationId = $db->insertID();
        $db->table('support_messages')->insert([
            'conversation_id' => $conversationId,
            'sender_id' => session()->get('user_id'),
            'body' => $message,
            'created_at' => $now,
        ]);
        if ($db->transStatus() === false) {
            $db->transRollback();
            log_message('error', 'Could not create support conversation for user {userId}', ['userId' => session()->get('user_id')]);
            return redirect()->to('/support')->withInput()->with('error', 'Permintaan bantuan gagal dikirim. Silakan coba kembali.');
        }
        $db->transCommit();
        return redirect()->to('/support/' . $conversationId)->with('success', 'Permintaan bantuan berhasil dikirim.');
    }

    public function conversation(int $id)
    {
        $conversation = $this->findAccessibleConversation($id);
        $db = db_connect();
        $messages = $db->table('support_messages m')->select('m.*,u.name AS sender_name,u.avatar AS sender_avatar,r.name AS sender_role')
            ->join('users u', 'u.id=m.sender_id')->join('roles r', 'r.id=u.role_id')
            ->where('m.conversation_id', $id)->orderBy('m.id', 'ASC')->get()->getResultArray();
        $db->table('support_messages')->where('conversation_id', $id)
            ->where('sender_id !=', session()->get('user_id'))->where('read_at', null)
            ->update(['read_at' => date('Y-m-d H:i:s')]);

        return view('support/conversation', [
            'conversation' => $conversation,
            'messages' => $messages,
            'role' => session()->get('role'),
        ]);
    }

    public function send(int $id)
    {
        $conversation = $this->findAccessibleConversation($id);
        if ($conversation['status'] !== 'Open') {
            return redirect()->to('/support/' . $id)->with('error', 'Percakapan sudah ditutup dan tidak dapat menerima balasan.');
        }
        $rules = ['message' => 'required|min_length[1]|max_length[3000]'];
        if (!$this->validate($rules)) {
            return redirect()->to('/support/' . $id)->with('error', 'Pesan harus berisi 1 sampai 3000 karakter.');
        }
        $message = trim((string) $this->request->getPost('message'));
        if ($message === '') {
            return redirect()->to('/support/' . $id)->with('error', 'Pesan tidak boleh kosong.');
        }
        $db = db_connect();
        $now = date('Y-m-d H:i:s');
        $db->transBegin();
        $db->table('support_messages')->insert([
            'conversation_id' => $id,
            'sender_id' => session()->get('user_id'),
            'body' => $message,
            'created_at' => $now,
        ]);
        $db->table('support_conversations')->where('id', $id)->update(['updated_at' => $now]);
        if ($db->transStatus() === false) {
            $db->transRollback();
            log_message('error', 'Could not send support message for conversation {conversationId}', ['conversationId' => $id]);
            return redirect()->to('/support/' . $id)->with('error', 'Pesan gagal dikirim. Silakan coba kembali.');
        }
        $db->transCommit();
        return redirect()->to('/support/' . $id);
    }

    public function updateStatus(int $id)
    {
        $conversation = $this->findAccessibleConversation($id);
        $role = (string) session()->get('role');
        $status = (string) $this->request->getPost('status');
        if (!in_array($status, ['Open', 'Closed'], true)) {
            return redirect()->to('/support/' . $id)->with('error', 'Status percakapan tidak valid.');
        }
        if ($role === 'customer' && ($status !== 'Closed' || $conversation['status'] !== 'Open')) {
            return redirect()->to('/support/' . $id)->with('error', 'Customer hanya dapat menutup percakapan yang masih aktif.');
        }
        $db = db_connect();
        $updated = $db->table('support_conversations')->where('id', $id)->update([
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        if (!$updated && $db->error()['code'] !== 0) {
            log_message('error', 'Could not change status for support conversation {conversationId}: {error}', [
                'conversationId' => $id,
                'error' => $db->error()['message'],
            ]);
            return redirect()->to('/support/' . $id)->with('error', 'Status percakapan gagal diperbarui.');
        }
        return redirect()->to('/support/' . $id)->with('success', $status === 'Closed' ? 'Percakapan ditutup.' : 'Percakapan dibuka kembali.');
    }

    private function findAccessibleConversation(int $id): array
    {
        $db = db_connect();
        $conversation = $db->table('support_conversations c')
            ->select('c.*,u.name AS customer_name,u.email AS customer_email')
            ->join('users u', 'u.id=c.customer_id')->where('c.id', $id)->get()->getRowArray();
        if (!$conversation) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $role = (string) session()->get('role');
        $userId = (int) session()->get('user_id');
        $allowed = match ($role) {
            'customer' => (int) $conversation['customer_id'] === $userId,
            'admin' => true,
            'officer' => $conversation['assigned_role'] === 'officer',
            default => false,
        };
        if (!$allowed) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return $conversation;
    }

    private function dashboardPath(string $role): string
    {
        return match ($role) {
            'admin' => '/admin/dashboard',
            'organizer' => '/organizer/dashboard',
            'officer' => '/officer/dashboard',
            default => '/customer/dashboard',
        };
    }
}
