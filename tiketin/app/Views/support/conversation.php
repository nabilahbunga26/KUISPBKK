<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<section class="section-pad support-page">
    <div class="container">
        <a class="support-back-link" href="<?= site_url('/support') ?>"><i class="bi bi-arrow-left me-2"></i>Kembali ke <?= $role === 'customer' ? 'bantuan saya' : 'inbox' ?></a>
        <?php if ($msg = session()->getFlashdata('error')): ?><div class="alert alert-danger mt-3"><?= esc($msg) ?></div><?php endif ?>
        <div class="support-thread">
            <header class="support-thread-header">
                <div class="support-thread-avatar"><i class="bi bi-<?= $role === 'customer' ? 'headset' : 'person' ?>"></i></div>
                <div class="support-thread-title"><span class="profile-role-pill"><?= $role === 'customer' ? 'Tim ' . esc(ucfirst($conversation['assigned_role'])) : 'Customer' ?></span><h1><?= esc($conversation['subject']) ?></h1><p><?= $role === 'customer' ? 'Tim bantuan TIKETIN' : esc($conversation['customer_name']) . ' · ' . esc($conversation['customer_email']) ?></p></div>
                <div class="support-thread-actions"><span class="status <?= $conversation['status'] === 'Open' ? 'published' : 'cancelled' ?>"><?= $conversation['status'] === 'Open' ? 'Aktif' : 'Selesai' ?></span>
                    <?php if ($role !== 'customer' || $conversation['status'] === 'Open'): ?><form method="post" action="<?= site_url('/support/' . $conversation['id'] . '/status') ?>"><?= csrf_field() ?><input type="hidden" name="status" value="<?= $conversation['status'] === 'Open' ? 'Closed' : 'Open' ?>"><button class="btn btn-sm btn-outline-pink" type="submit"><?= $conversation['status'] === 'Open' ? 'Tutup percakapan' : 'Buka kembali' ?></button></form><?php endif ?>
                </div>
            </header>
            <div class="support-thread-messages">
                <div class="support-thread-intro"><span><i class="bi bi-shield-check"></i></span><strong>Percakapan privat</strong><small>Pesan hanya dapat dilihat oleh customer dan tim bantuan yang menangani.</small></div>
                <?php foreach ($messages as $message): $mine = (int) $message['sender_id'] === (int) session()->get('user_id'); ?>
                    <article class="support-message <?= $mine ? 'support-message-mine' : 'support-message-other' ?>">
                        <?php if (!$mine): ?><span class="support-message-avatar"><?= esc(strtoupper(substr($message['sender_name'], 0, 1))) ?></span><?php endif ?>
                        <div class="support-message-content"><div class="support-message-meta"><strong><?= $mine ? 'Anda' : esc($message['sender_name']) ?></strong><small><?= esc(ucfirst($message['sender_role'])) ?> · <?= date('d M Y, H:i', strtotime($message['created_at'])) ?></small></div><div class="support-message-bubble"><?= nl2br(esc($message['body'])) ?></div></div>
                        <?php if ($mine): ?><span class="support-message-avatar support-message-avatar-mine"><i class="bi bi-person-fill"></i></span><?php endif ?>
                    </article>
                <?php endforeach ?>
            </div>
            <?php if ($conversation['status'] === 'Open'): ?>
                <form class="support-reply-form" method="post" action="<?= site_url('/support/' . $conversation['id'] . '/messages') ?>">
                    <?= csrf_field() ?>
                    <label class="visually-hidden" for="reply-message">Tulis balasan</label>
                    <textarea id="reply-message" name="message" class="form-control" rows="3" maxlength="3000" placeholder="Tulis pesan yang jelas dan sopan..." required></textarea>
                    <div class="support-compose-footer"><small>Hindari membagikan password, PIN, atau kode pembayaran.</small><button class="btn btn-pink" type="submit"><i class="bi bi-send me-2"></i>Kirim balasan</button></div>
                </form>
            <?php else: ?><div class="support-closed-notice"><i class="bi bi-check2-circle me-2"></i>Percakapan ini sudah selesai. <?php if ($role === 'customer'): ?>Buat percakapan baru untuk bantuan lanjutan.<?php else: ?>Anda dapat membukanya kembali untuk melanjutkan.<?php endif ?></div><?php endif ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
