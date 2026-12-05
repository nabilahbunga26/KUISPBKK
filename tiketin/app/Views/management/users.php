<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<section class="section-pad">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div><p class="eyebrow mb-1">Kontrol platform</p><h2>Manajemen Pengguna</h2><p class="text-muted mb-0">Cari akun dan kelola akses customer, organizer, serta petugas.</p></div>
            <form method="get" class="d-flex gap-2"><input class="form-control" name="q" value="<?= esc($search) ?>" placeholder="Nama, email, atau role"><button class="btn btn-pink"><i class="bi bi-search me-1"></i>Cari</button><?php if($search!==''): ?><a class="btn btn-light" href="<?= site_url('/admin/users') ?>">Reset</a><?php endif ?></form>
        </div>
        <div class="detail-card">
            <div class="d-flex justify-content-between align-items-center mb-3"><strong><?= count($users) ?> akun ditemukan</strong><span class="text-muted small">Akun admin yang sedang digunakan dilindungi</span></div>
            <div class="table-responsive"><table class="table align-middle">
                <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Akses</th></tr></thead>
                <tbody><?php foreach($users as $user): ?><tr>
                    <td><strong><?= esc($user['name']) ?></strong></td><td><?= esc($user['email']) ?></td>
                    <td><span class="status published"><?= esc(ucfirst($user['role_name'])) ?></span></td>
                    <td><span class="status <?= $user['status']?'published':'cancelled' ?>"><?= $user['status']?'Aktif':'Nonaktif' ?></span></td>
                    <td><?php if((int)$user['id']===(int)session()->get('user_id')): ?><span class="small text-muted">Akun aktif Anda</span><?php else: ?>
                        <form method="post" action="<?= site_url('/admin/users/'.$user['id'].'/status') ?>"><?= csrf_field() ?>
                            <button class="btn btn-sm <?= $user['status']?'btn-outline-danger':'btn-outline-success' ?>" type="submit"><i class="bi <?= $user['status']?'bi-person-dash':'bi-person-check' ?> me-1"></i><?= $user['status']?'Nonaktifkan':'Aktifkan' ?></button>
                        </form>
                    <?php endif ?></td>
                </tr><?php endforeach ?><?php if(!$users): ?><tr><td colspan="5" class="text-center text-muted py-4">Tidak ada pengguna yang cocok.</td></tr><?php endif ?></tbody>
            </table></div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
