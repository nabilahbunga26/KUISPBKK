<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<section class="auth-page"><div class="auth-art"><div class="auth-art-card"><div class="auth-shape"><i class="bi bi-ticket-perforated-fill"></i></div></div></div><div class="auth-box"><form class="auth-form" method="post" action="<?= site_url('/auth/login') ?>">
<?= csrf_field() ?><p class="eyebrow mb-2">Selamat datang kembali</p><h2>Masuk ke TIKETIN</h2><p class="text-muted mb-4">Masuk untuk mengelola pemesanan dan tiketmu.</p>
<?php $errors=session()->getFlashdata('errors'); if($errors): ?><div class="alert alert-danger small"><?= esc(implode(' ', $errors)) ?></div><?php endif ?>
<label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" value="<?= old('email') ?>" autocomplete="username" required>
<label class="form-label">Password</label><input class="form-control" type="password" name="password" autocomplete="current-password" required>
<button class="btn btn-pink w-100 mt-4" type="submit">Masuk</button><p class="text-center mt-3 small">Belum punya akun? <a href="<?= site_url('/register') ?>" class="text-danger fw-bold text-decoration-none">Daftar sekarang</a></p>
</form></div></section>
<?= $this->endSection() ?>
