<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="app-shell">
    <aside class="app-sidebar">
        <a class="sidebar-brand" href="<?= site_url('/') ?>"><img src="<?= base_url('assets/ticketin-logo.png') ?>" alt="TIKETIN" class="sidebar-brand-logo"></a>
        <nav class="sidebar-nav">
            <a class="active" href="<?= site_url('/customer/dashboard') ?>"><i class="bi bi-grid-1x2"></i><span>Ringkasan</span></a>
            <a href="<?= site_url('/customer/bookings') ?>"><i class="bi bi-receipt"></i><span>Pesanan</span></a>
            <a href="<?= site_url('/customer/tickets') ?>"><i class="bi bi-ticket-perforated"></i><span>Tiket Saya</span></a>
            <a href="<?= site_url('/events') ?>"><i class="bi bi-calendar2-week"></i><span>Jelajahi Acara</span></a>
            <a href="<?= site_url('/profile') ?>"><i class="bi bi-person-circle"></i><span>Profil Akun</span></a>
            <a href="<?= site_url('/support') ?>"><i class="bi bi-chat-dots"></i><span>Pusat Bantuan</span></a>
        </nav>
        <div class="sidebar-user"><span class="sidebar-avatar"><?= esc(substr(session()->get('name'),0,1)) ?></span><div><strong><?= esc(session()->get('name')) ?></strong><small>Customer</small></div></div>
    </aside>
    <main class="app-content">
        <div class="dashboard-topbar"><div><p class="eyebrow mb-1">Dashboard Customer</p><h2>Halo, <?= esc(explode(' ',session()->get('name'))[0]) ?> 👋</h2></div><div class="dashboard-actions"><a class="icon-action" href="<?= site_url('/events') ?>" title="Cari acara"><i class="bi bi-search"></i></a><button class="icon-action notification-button" title="Notifikasi"><i class="bi bi-bell"></i><span><?= count($notifications) ?></span></button></div></div>
        <div class="kpi-grid">
            <div class="kpi-card"><div class="kpi-icon pink"><i class="bi bi-ticket-perforated"></i></div><div><small>Total Pemesanan</small><strong><?= $total ?></strong><span><?= $counts['Paid'] ?> berhasil dibayar</span></div></div>
            <div class="kpi-card"><div class="kpi-icon green"><i class="bi bi-check2-circle"></i></div><div><small>Tiket Aktif</small><strong><?= count($tickets) ?></strong><span>Siap digunakan</span></div></div>
            <div class="kpi-card"><div class="kpi-icon amber"><i class="bi bi-clock-history"></i></div><div><small>Menunggu Bayar</small><strong><?= $counts['Pending'] ?></strong><span>Bayar sebelum kedaluwarsa</span></div></div>
            <div class="kpi-card"><div class="kpi-icon blue"><i class="bi bi-wallet2"></i></div><div><small>Total Belanja</small><strong>Rp <?= number_format($spent/1000000,1,",",".") ?> jt</strong><span>Pembayaran terverifikasi</span></div></div>
        </div>
        <div class="dashboard-grid">
            <section class="panel panel-wide"><div class="panel-head"><div><p class="panel-kicker">Aktivitas terkini</p><h5>Pemesanan Terbaru</h5></div><a href="<?= site_url('/customer/bookings') ?>">Lihat semua</a></div><div class="table-responsive"><table class="table app-table"><thead><tr><th>Acara / Booking</th><th>Dipesan</th><th>Status</th><th>Total</th><th>Batas Pembayaran</th><th></th></tr></thead><tbody><?php foreach($bookings as $b): ?><tr><td><div class="table-primary"><span class="table-icon"><i class="bi bi-ticket-perforated"></i></span><div><strong><?= esc($b['code']) ?></strong><small>Pesanan #<?= $b['id'] ?></small></div></div></td><td><time data-local-datetime datetime="<?= esc(gmdate('Y-m-d\TH:i:s\Z', strtotime($b['created_at'].' UTC'))) ?>"><?= esc($b['created_at']) ?></time></td><td><span class="status <?= strtolower($b['status']) ?>"><?= esc($b['status']) ?></span></td><td><strong>Rp <?= number_format($b['total'],0,",",".") ?></strong></td><td><?php if($b['status']==='Pending'): ?><span class="table-countdown" data-expires="<?= esc(date('c',strtotime($b['expires_at']))) ?>">15:00</span><?php else:?><span class="text-muted">-</span><?php endif ?></td><td><?php if($b['status']==='Pending'): ?><a class="btn btn-sm btn-pink" href="<?= site_url('/customer/payments/'.$b['code'].'/demo') ?>">Bayar</a><?php else:?><a class="btn btn-sm btn-light" href="<?= site_url('/customer/tickets') ?>">Detail</a><?php endif ?></td></tr><?php endforeach ?><?php if(!$bookings): ?><tr><td colspan="6"><div class="empty-table"><i class="bi bi-receipt"></i><strong>Belum ada riwayat pemesanan</strong><span>Acara yang dibeli akan tampil di sini.</span></div></td></tr><?php endif ?></tbody></table></div></section>
            <aside class="panel"><div class="panel-head"><div><p class="panel-kicker">Pemberitahuan</p><h5>Notifikasi</h5></div><span class="unread-badge"><?= count($notifications) ?></span></div><div class="activity-list"><?php if($notifications): ?><?php foreach($notifications as $n): ?><div class="activity-item"><span class="activity-dot"><i class="bi bi-bell"></i></span><div><strong><?= esc($n['action']) ?></strong><small><time data-local-datetime datetime="<?= esc(gmdate('Y-m-d\TH:i:s\Z', strtotime($n['created_at'].' UTC'))) ?>"><?= esc($n['created_at']) ?></time></small></div></div><?php endforeach ?><?php else:?><div class="activity-item"><span class="activity-dot"><i class="bi bi-ticket-perforated"></i></span><div><strong>Tiket siap setelah pembayaran</strong><small>Riwayat status akan muncul di sini</small></div></div><div class="activity-item"><span class="activity-dot"><i class="bi bi-shield-check"></i></span><div><strong>Akun dilindungi</strong><small>Aktivitas login tercatat aman</small></div></div><?php endif ?></div></aside>
        </div>
        <div class="dashboard-grid lower">
            <section class="panel"><div class="panel-head"><div><p class="panel-kicker">Tiket mendatang</p><h5>Tiket Saya</h5></div><a href="<?= site_url('/customer/tickets') ?>">Semua tiket</a></div><div class="mini-ticket-list"><?php foreach($tickets as $t): ?><a class="mini-ticket" href="<?= site_url('/customer/tickets') ?>"><span class="mini-ticket-date"><?= date('d',strtotime($t['starts_at'])) ?><small><?= strtoupper(date('M',strtotime($t['starts_at']))) ?></small></span><div><strong><?= esc($t['event_title']) ?></strong><small><i class="bi bi-geo-alt"></i><?= esc($t['venue']) ?></small></div><span class="status <?= strtolower($t['status']) ?>"><?= esc($t['status']) ?></span></a><?php endforeach ?><?php if(!$tickets): ?><div class="empty-table compact"><i class="bi bi-ticket-perforated"></i><strong>Tidak ada tiket aktif</strong></div><?php endif ?></div></section>
            <section class="panel"><div class="panel-head"><div><p class="panel-kicker">Rekomendasi</p><h5>Acara Mendatang</h5></div><a href="<?= site_url('/events') ?>">Eksplorasi</a></div><div class="recommendation-list"><?php foreach($upcoming as $e): ?><a class="recommendation-item" href="<?= site_url('/events/'.$e['slug']) ?>"><img src="<?= esc($e['poster']) ?>" alt="<?= esc($e['title']) ?>"><div><strong><?= esc($e['title']) ?></strong><small><?= date('d M Y',strtotime($e['starts_at'])) ?> · <?= esc($e['venue']) ?></small></div><i class="bi bi-chevron-right"></i></a><?php endforeach ?></div></section>
        </div>
    </main>
</div>
<script>
const refreshPaymentCountdowns=()=>{
 document.querySelectorAll('.table-countdown[data-expires]').forEach(el=>{
  const remaining=Math.max(0,Math.floor((new Date(el.dataset.expires).getTime()-Date.now())/1000));
  const minutes=Math.floor(remaining/60),seconds=remaining%60;
  el.textContent=String(minutes).padStart(2,'0')+':'+String(seconds).padStart(2,'0');
  el.classList.toggle('danger',remaining<=60);
 });
};
refreshPaymentCountdowns();
setInterval(refreshPaymentCountdowns,1000);
</script>
<?= $this->endSection() ?>
