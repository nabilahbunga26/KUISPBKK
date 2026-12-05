<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<section class="section-pad">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div><p class="eyebrow mb-1">Workspace Petugas</p><h2>Dashboard Check-in</h2><p class="text-muted mb-0">Kelola acara yang ditugaskan dan pantau kehadiran peserta.</p></div>
            <div class="d-flex flex-wrap gap-2"><a class="btn btn-outline-pink" href="<?= site_url('/profile') ?>"><i class="bi bi-person-circle me-2"></i>Profil Akun</a><a class="btn btn-outline-pink" href="<?= site_url('/support') ?>"><i class="bi bi-chat-dots me-2"></i>Bantuan Customer</a><a class="btn btn-outline-pink" href="<?= site_url('/officer/reports/check-ins/export') ?>"><i class="bi bi-file-earmark-spreadsheet me-2"></i>Unduh Laporan Excel</a><a class="btn btn-pink" href="<?= site_url('/officer/check-in') ?>"><i class="bi bi-qr-code-scan me-2"></i>Buka Pemindai</a></div>
        </div>
        <div class="kpi-grid">
            <div class="kpi-card"><div class="kpi-icon pink"><i class="bi bi-calendar-event"></i></div><div><small>Acara Ditugaskan</small><strong><?= number_format($eventCount) ?></strong><span>akses aktif petugas</span></div></div>
            <div class="kpi-card"><div class="kpi-icon green"><i class="bi bi-person-check"></i></div><div><small>Check-in Anda</small><strong><?= number_format($totalCheckins) ?></strong><span>tiket tervalidasi</span></div></div>
            <div class="kpi-card"><div class="kpi-icon blue"><i class="bi bi-clipboard-data"></i></div><div><small>Riwayat Terbaru</small><strong><?= number_format(count($recent)) ?></strong><span>ditampilkan di bawah</span></div></div>
        </div>
        <div class="dashboard-grid lower">
            <section class="panel panel-wide">
                <div class="panel-head"><div><p class="panel-kicker">Jadwal operasional</p><h5>Acara Ditugaskan</h5></div><a href="<?= site_url('/officer/check-in') ?>">Mulai check-in</a></div>
                <div class="table-responsive"><table class="table app-table"><thead><tr><th>Acara</th><th>Tanggal</th><th>Lokasi</th><th>Check-in</th><th></th></tr></thead><tbody>
                    <?php foreach($events as $event): ?><tr><td><strong><?= esc($event['title']) ?></strong></td><td><?= date('d M Y, H:i',strtotime($event['starts_at'])) ?></td><td><?= esc($event['venue']) ?></td><td><span class="status published"><?= number_format($event['checkins']) ?> hadir</span></td><td><a class="btn btn-sm btn-pink" href="<?= site_url('/officer/check-in') ?>">Pindai</a></td></tr><?php endforeach ?>
                    <?php if(!$events): ?><tr><td colspan="5" class="text-center text-muted py-4">Belum ada acara yang ditugaskan ke akun ini.</td></tr><?php endif ?>
                </tbody></table></div>
            </section>
            <section class="panel">
                <div class="panel-head"><div><p class="panel-kicker">Aktivitas terbaru</p><h5>Log Check-in</h5></div></div>
                <div class="activity-list"><?php foreach($recent as $scan): ?><div class="activity-item"><span class="activity-dot"><i class="bi bi-person-check"></i></span><div><strong><?= esc($scan['attendee_name']) ?></strong><small><?= esc($scan['event_title']) ?> · <?= date('d M, H:i',strtotime($scan['checked_at'])) ?></small></div></div><?php endforeach ?><?php if(!$recent): ?><div class="text-muted small">Belum ada check-in tercatat.</div><?php endif ?></div>
            </section>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
