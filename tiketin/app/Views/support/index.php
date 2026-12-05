<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<section class="section-pad support-page">
    <div class="container">
        <div class="support-heading"><div><p class="eyebrow mb-1"><?= $role === 'customer' ? 'Pusat bantuan TIKETIN' : 'Workspace layanan' ?></p><h1><?= $role === 'customer' ? 'Ada yang bisa kami bantu?' : 'Inbox Bantuan Customer' ?></h1><p><?= $role === 'customer' ? 'Kirim pertanyaan dan lanjutkan percakapan dengan tim kami.' : 'Balas pertanyaan customer dan pantau status permintaan bantuan.' ?></p></div>
            <?php if ($role !== 'customer'): ?><span class="support-team-badge"><i class="bi bi-headset me-2"></i>Tim <?= $role === 'admin' ? 'Admin' : 'Officer' ?></span><?php endif ?>
        </div>
        <?php if ($msg = session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc($msg) ?></div><?php endif ?>
        <?php if ($errors = session()->getFlashdata('errors')): ?><div class="alert alert-danger"><?= esc(implode(' ', $errors)) ?></div><?php endif ?>

        <div class="support-layout <?= $role === 'customer' ? 'support-layout-customer' : '' ?>">
            <section class="detail-card support-inbox-card">
                <div class="support-inbox-heading"><div><h2><?= $role === 'customer' ? 'Percakapan saya' : 'Permintaan bantuan' ?></h2><p><?= count($conversations) ?> percakapan</p></div><i class="bi bi-chat-square-text"></i></div>
                <div class="support-conversation-list">
                    <?php foreach ($conversations as $item): ?>
                        <a class="support-conversation-item <?= (int) service('uri')->getSegment(2) === (int) $item['id'] ? 'selected' : '' ?>" href="<?= site_url('/support/' . $item['id']) ?>">
                            <span class="support-conversation-avatar"><?= esc(strtoupper(substr($item['customer_name'], 0, 1))) ?></span>
                            <span class="support-conversation-copy"><strong><?= esc($item['subject']) ?></strong><small><?= $role === 'customer' ? 'Tim ' . ucfirst($item['assigned_role']) : esc($item['customer_name']) ?> · <?= esc($item['last_message']['body'] ?? 'Belum ada pesan') ?></small></span>
                            <span class="support-conversation-meta"><span class="status <?= $item['status'] === 'Open' ? 'published' : 'cancelled' ?>"><?= esc($item['status'] === 'Open' ? 'Aktif' : 'Selesai') ?></span><?php if ($item['unread']): ?><small class="support-unread"><?= number_format($item['unread']) ?></small><?php endif ?></span>
                        </a>
                    <?php endforeach ?>
                    <?php if (!$conversations): ?><div class="support-empty"><span><i class="bi bi-chat-heart"></i></span><strong>Belum ada percakapan</strong><small><?= $role === 'customer' ? 'Mulai percakapan baru jika membutuhkan bantuan.' : 'Permintaan customer akan tampil di sini.' ?></small></div><?php endif ?>
                </div>
            </section>

            <?php if ($role === 'customer'): ?>
                <section class="detail-card support-new-card">
                    <div class="profile-section-heading"><span class="profile-section-icon"><i class="bi bi-pencil-square"></i></span><div><h2>Mulai percakapan</h2><p>Tim kami akan membantu melalui pesan di akun ini.</p></div></div>
                    <form method="post" action="<?= site_url('/support') ?>">
                        <?= csrf_field() ?>
                        <label class="form-label" for="support-team">Hubungi tim</label>
                        <select class="form-select mb-3" id="support-team" name="team" required><option value="admin" <?= old('team', 'admin') === 'admin' ? 'selected' : '' ?>>Admin · akun, pesanan, dan pembayaran</option><option value="officer" <?= old('team') === 'officer' ? 'selected' : '' ?>>Officer · tiket dan check-in acara</option></select>
                        <label class="form-label" for="support-subject">Topik</label><input class="form-control mb-3" id="support-subject" name="subject" value="<?= esc(old('subject')) ?>" maxlength="120" placeholder="Contoh: Bantuan pembayaran tiket" required>
                        <label class="form-label" for="support-message">Ceritakan kebutuhan Anda</label><textarea class="form-control support-message-input" id="support-message" name="message" rows="6" maxlength="3000" placeholder="Tuliskan detail agar tim kami dapat membantu dengan tepat." required><?= esc(old('message')) ?></textarea>
                        <div class="support-compose-footer"><small>Jangan kirim password atau informasi pembayaran sensitif.</small><button class="btn btn-pink" type="submit"><i class="bi bi-send me-2"></i>Kirim pesan</button></div>
                    </form>
                </section>
            <?php else: ?>
                <section class="support-team-note"><span><i class="bi bi-lightbulb"></i></span><div><strong>Tips layanan</strong><p>Buka percakapan untuk melihat konteks lengkap, membaca pesan, dan membalas customer. Percakapan Officer diarahkan khusus ke antrean Officer.</p></div></section>
            <?php endif ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
