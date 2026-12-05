<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php
$roleLabels = ['admin' => 'Administrator', 'organizer' => 'Organizer', 'officer' => 'Petugas', 'customer' => 'Customer'];
$avatarUrl = !empty($user['avatar']) ? site_url('/profile/avatar/' . $user['avatar']) : '';
$initials = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $user['name']) ?: 'T', 0, 1));
?>
<section class="section-pad profile-page">
    <div class="container">
        <div class="profile-cover">
            <div class="profile-cover-orb profile-cover-orb-one"></div>
            <div class="profile-cover-orb profile-cover-orb-two"></div>
            <div class="profile-cover-content">
                <span class="profile-cover-label"><i class="bi bi-person-badge me-2"></i>AKUN TIKETIN</span>
                <h1>Profil & preferensi akun</h1>
                <p>Kelola informasi, keamanan, dan kebutuhan akun Anda di satu tempat.</p>
            </div>
            <div class="profile-cover-icon"><i class="bi bi-stars"></i></div>
        </div>

        <?php if ($msg = session()->getFlashdata('error')): ?><div class="alert alert-danger mt-3"><?= esc($msg) ?></div><?php endif ?>
        <?php if ($msg = session()->getFlashdata('success')): ?><div class="alert alert-success mt-3"><?= esc($msg) ?></div><?php endif ?>

        <div class="profile-overview-card">
            <div class="profile-avatar-wrap">
                <?php if ($avatarUrl !== ''): ?><img class="profile-avatar" src="<?= esc($avatarUrl) ?>" alt="Foto profil <?= esc($user['name']) ?>">
                <?php else: ?><span class="profile-avatar profile-avatar-initial"><?= esc($initials) ?></span><?php endif ?>
                <span class="profile-online-indicator" title="Akun aktif"></span>
            </div>
            <div class="profile-overview-copy">
                <span class="profile-role-pill"><i class="bi bi-patch-check-fill"></i><?= esc($roleLabels[$user['role_name']] ?? ucfirst($user['role_name'])) ?></span>
                <h2><?= esc($user['name']) ?></h2>
                <p><?= esc($user['email']) ?></p>
                <small><i class="bi bi-calendar3 me-1"></i>Bergabung <?= !empty($user['created_at']) ? date('d M Y', strtotime($user['created_at'])) : 'sebagai anggota TIKETIN' ?></small>
            </div>
            <?php if (in_array($user['role_name'], ['customer', 'admin', 'officer'], true)): ?><a class="btn btn-outline-pink profile-help-link" href="<?= site_url('/support') ?>"><i class="bi bi-chat-dots me-2"></i><?= $user['role_name'] === 'customer' ? 'Pusat Bantuan' : 'Inbox Bantuan' ?></a><?php else: ?><a class="btn btn-outline-pink profile-help-link" href="<?= site_url('/organizer/events') ?>"><i class="bi bi-calendar-event me-2"></i>Kelola Acara</a><?php endif ?>
        </div>

        <div class="profile-stat-grid">
            <?php foreach ($stats as $stat): ?><article class="profile-stat-card"><span><i class="bi <?= esc($stat['icon']) ?>"></i></span><div><strong><?= number_format((int) $stat['value']) ?></strong><small><?= esc($stat['label']) ?></small></div></article><?php endforeach ?>
        </div>

        <div class="profile-content-grid">
            <section class="detail-card profile-form-card">
                <div class="profile-section-heading"><span class="profile-section-icon"><i class="bi bi-person-lines-fill"></i></span><div><h3>Informasi pribadi</h3><p>Perbarui nama dan cara tim TIKETIN menghubungi Anda.</p></div></div>
                <?php $errors = session()->getFlashdata('errors'); if ($errors): ?><div class="alert alert-danger small"><?= esc(implode(' ', $errors)) ?></div><?php endif ?>
                <form method="post" action="<?= site_url('/profile') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label">Nama lengkap</label><input class="form-control" name="name" value="<?= esc(old('name', $user['name'])) ?>" autocomplete="name" required></div>
                        <div class="col-12"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?= esc(old('email', $user['email'])) ?>" autocomplete="email" required><small class="form-text text-muted">Email digunakan untuk masuk ke akun TIKETIN.</small></div>
                        <div class="col-12"><label class="form-label">Nomor telepon <span class="text-muted fw-normal">(opsional)</span></label><input class="form-control" name="phone" value="<?= esc(old('phone', $user['phone'] ?? '')) ?>" autocomplete="tel" placeholder="Contoh: 081234567890"></div>
                        <div class="col-12"><label class="form-label">Foto profil</label><input class="form-control" type="file" name="avatar" accept="image/jpeg,image/png,image/webp"><small class="form-text text-muted">Format JPG, PNG, atau WEBP · Maksimal 3 MB.</small></div>
                    </div>
                    <div class="profile-save-row"><span><i class="bi bi-shield-check me-1"></i>Informasi akun Anda tidak ditampilkan ke publik.</span><button class="btn btn-pink" type="submit"><i class="bi bi-check2 me-1"></i>Simpan perubahan</button></div>
                </form>
            </section>

            <aside class="profile-side-stack">
                <section class="detail-card profile-security-card">
                    <div class="profile-section-heading"><span class="profile-section-icon"><i class="bi bi-shield-lock"></i></span><div><h3>Keamanan akun</h3><p>Gunakan password yang kuat dan unik.</p></div></div>
                    <?php $passwordErrors = session()->getFlashdata('password_errors'); if ($passwordErrors): ?><div class="alert alert-danger small"><?= esc(implode(' ', $passwordErrors)) ?></div><?php endif ?>
                    <?php if ($msg = session()->getFlashdata('password_error')): ?><div class="alert alert-danger small"><?= esc($msg) ?></div><?php endif ?>
                    <form method="post" action="<?= site_url('/profile/password') ?>">
                        <?= csrf_field() ?>
                        <label class="form-label">Password saat ini</label><input class="form-control mb-3" type="password" name="current_password" autocomplete="current-password" required>
                        <label class="form-label">Password baru</label><input class="form-control mb-3" type="password" name="new_password" minlength="8" autocomplete="new-password" required>
                        <label class="form-label">Konfirmasi password baru</label><input class="form-control" type="password" name="new_password_confirm" minlength="8" autocomplete="new-password" required>
                        <button class="btn btn-outline-pink w-100 mt-3" type="submit"><i class="bi bi-key me-1"></i>Perbarui password</button>
                    </form>
                </section>
                <?php if (in_array($user['role_name'], ['customer', 'admin', 'officer'], true)): ?><section class="profile-help-card">
                    <span><i class="bi bi-headset"></i></span><div><strong><?= $user['role_name'] === 'customer' ? 'Butuh bantuan?' : 'Inbox bantuan' ?></strong><p><?= $user['role_name'] === 'customer' ? 'Hubungi tim support tentang akun, tiket, atau pembayaran.' : 'Buka percakapan customer yang membutuhkan bantuan.' ?></p><a href="<?= site_url('/support') ?>"><?= $user['role_name'] === 'customer' ? 'Buka percakapan' : 'Lihat inbox' ?> <i class="bi bi-arrow-right ms-1"></i></a></div>
                </section><?php else: ?><section class="profile-help-card">
                    <span><i class="bi bi-calendar-event"></i></span><div><strong>Workspace organizer</strong><p>Kelola event dan pantau pemesanan langsung dari dashboard organizer.</p><a href="<?= site_url('/organizer/dashboard') ?>">Buka dashboard <i class="bi bi-arrow-right ms-1"></i></a></div>
                </section><?php endif ?>
            </aside>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
