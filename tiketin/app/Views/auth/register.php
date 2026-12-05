<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<section class="auth-page"><div class="auth-art"><div class="auth-art-card"><div class="auth-shape"><i class="bi bi-stars"></i></div></div></div><div class="auth-box"><form class="auth-form" method="post" action="<?= site_url('/auth/register') ?>">
<?= csrf_field() ?><p class="eyebrow mb-2">Mulai pengalamanmu</p><h2>Buat Akun Baru</h2><p class="text-muted mb-4">Daftar gratis untuk memesan tiket acara.</p>
<?php $errors=session()->getFlashdata('errors'); if($errors): ?><div class="alert alert-danger small"><?= esc(implode(' ', $errors)) ?></div><?php endif ?>
<label class="form-label">Nama lengkap</label><input class="form-control mb-3" name="name" value="<?= old('name') ?>" required>
<label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" value="<?= old('email') ?>" required>
<label class="form-label">Password</label><input class="form-control mb-3" type="password" name="password" minlength="6" required>
<label class="form-label">Konfirmasi Password</label><input class="form-control" type="password" name="password_confirm" minlength="6" required>
<button class="btn btn-pink w-100 mt-4">Daftar</button><p class="text-center mt-3 small">Sudah punya akun? <a href="<?= site_url('/login') ?>" class="text-danger fw-bold text-decoration-none">Masuk</a></p>
</form></div></section>
<?= $this->endSection() ?>
