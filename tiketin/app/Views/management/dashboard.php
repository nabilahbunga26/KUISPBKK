<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="app-shell">
    <aside class="app-sidebar management-sidebar">
        <a class="sidebar-brand" href="<?= site_url('/') ?>"><img src="<?= base_url('assets/ticketin-logo.png') ?>" alt="TIKETIN" class="sidebar-brand-logo"></a>
        <nav class="sidebar-nav">
            <a class="active" href="<?= site_url($role==='admin'?'/admin/dashboard':'/organizer/dashboard') ?>"><i class="bi bi-grid-1x2"></i><span>Ringkasan</span></a>
            <?php if($role==='admin'): ?>
            <a href="<?= site_url('/admin/users') ?>"><i class="bi bi-person-gear"></i><span>Pengguna</span></a>
            <a href="<?= site_url('/admin/events') ?>"><i class="bi bi-calendar-check"></i><span>Moderasi Acara</span></a>
            <a href="<?= site_url('/admin/reports') ?>"><i class="bi bi-bar-chart"></i><span>Laporan</span></a>
            <a href="<?= site_url('/support') ?>"><i class="bi bi-chat-dots"></i><span>Pusat Bantuan</span></a>
            <?php else: ?>
            <a href="<?= site_url('/organizer/events') ?>"><i class="bi bi-calendar-event"></i><span>Acara Saya</span></a>
            <a href="<?= site_url('/organizer/tickets') ?>"><i class="bi bi-ticket-detailed"></i><span>Kategori Tiket</span></a>
            <a href="<?= site_url('/organizer/bookings') ?>"><i class="bi bi-receipt-cutoff"></i><span>Pemesanan</span></a>
            <a href="<?= site_url('/organizer/attendees') ?>"><i class="bi bi-people"></i><span>Peserta</span></a>
            <?php endif ?>
            <a href="<?= site_url('/profile') ?>"><i class="bi bi-person-circle"></i><span>Profil Akun</span></a>
        </nav>
        <div class="sidebar-user"><span class="sidebar-avatar"><?= esc(substr(session()->get('name'),0,1)) ?></span><div><strong><?= esc(session()->get('name')) ?></strong><small><?= $role==='admin'?'Super Admin':'Event Organizer' ?></small></div></div>
    </aside>
    <main class="app-content">
        <div class="dashboard-topbar"><div><p class="eyebrow mb-1"><?= $role==='admin'?'Workspace Administrasi':'Workspace Penyelenggara' ?></p><h2><?= $role==='admin'?'Kontrol Platform':'Ringkasan Bisnis' ?></h2></div><div class="dashboard-actions"><?php if($role==='admin'): ?><a class="btn btn-outline-pink" href="<?= site_url('/admin/users') ?>"><i class="bi bi-person-gear me-1"></i>Kelola Pengguna</a><a class="btn btn-pink" href="<?= site_url('/admin/events') ?>"><i class="bi bi-calendar-check me-1"></i>Moderasi Acara</a><?php else: ?><a class="btn btn-pink" href="<?= site_url('/organizer/events/create') ?>"><i class="bi bi-plus-lg me-1"></i>Buat Acara</a><?php endif ?></div></div>
        <div class="kpi-grid">
            <?php $notifications=$notifications ?? []; $pending=$pending ?? 0; $checkins=$checkins ?? 0; $upcoming=$upcoming ?? []; $tickets=$tickets ?? ['sold'=>0,'available'=>0,'revenue'=>0]; ?>
            <div class="kpi-card"><div class="kpi-icon pink"><i class="bi bi-calendar-event"></i></div><div><small><?= $role==='admin'?'Acara Dipublikasikan':'Acara Aktif' ?></small><strong><?= count(array_filter($events,fn($e)=>$e['status']==='Published')) ?></strong><span><?= count($events) ?> seluruh acara<?= $role==='admin'?' · '.($drafts ?? 0).' draft':'' ?></span></div></div>
            <div class="kpi-card"><div class="kpi-icon green"><i class="bi bi-ticket-perforated"></i></div><div><small>Tiket Terjual</small><strong><?= number_format($tickets['sold']) ?></strong><span><?= number_format($tickets['available']) ?> tersedia</span></div></div>
            <div class="kpi-card"><div class="kpi-icon blue"><i class="bi bi-currency-dollar"></i></div><div><small>Pendapatan Terverifikasi</small><strong>Rp <?= number_format($tickets['revenue']/1000000,1,",",".") ?> jt</strong><span>Pembayaran terverifikasi</span></div></div>
            <div class="kpi-card"><div class="kpi-icon amber"><i class="bi bi-person-check"></i></div><div><small>Check-in</small><strong><?= $checkins ?></strong><span><?= $pending ?> menunggu pembayaran</span></div></div>
        </div>
        <?php if($role==='admin'): ?><div class="dashboard-grid lower"><section class="panel panel-wide"><div class="panel-head"><div><p class="panel-kicker">Kontrol platform</p><h5>Pengguna & moderasi</h5></div><a href="<?= site_url('/admin/reports') ?>">Lihat laporan</a></div><div class="d-flex flex-wrap gap-3"><a class="btn btn-light" href="<?= site_url('/admin/users') ?>"><i class="bi bi-people me-2"></i><?= number_format($users) ?> customer · <?= number_format($organizers ?? 0) ?> organizer · <?= number_format($officers ?? 0) ?> officer</a><a class="btn btn-light" href="<?= site_url('/admin/events') ?>"><i class="bi bi-clipboard-check me-2"></i><?= number_format($drafts ?? 0) ?> acara menunggu publikasi</a><a class="btn btn-pink" href="<?= site_url('/admin/reports') ?>"><i class="bi bi-file-earmark-spreadsheet me-2"></i>Unduh laporan transaksi</a></div></section></div><?php endif ?>
        <div class="dashboard-grid">
            <section class="panel panel-wide">
                <div class="panel-head"><div><p class="panel-kicker">Performa penjualan</p><h5>Ringkasan Acara</h5></div><a href="<?= site_url($role==='admin'?'/admin/events':'/organizer/events') ?>">Kelola semua</a></div>
                <div class="sales-chart" aria-label="Ringkasan tiket terjual"><div class="chart-bars"><?php $max=max(1,$tickets['sold']); for($i=0;$i<7;$i++): $height=38+(($i*19+$tickets['sold'])%48); ?><div><span style="height:<?= $height ?>%"></span><small><?= ['Sen','Sel','Rab','Kam','Jum','Sab','Min'][$i] ?></small></div><?php endfor ?></div></div>
            </section>
            <aside class="panel"><div class="panel-head"><div><p class="panel-kicker">Aktivitas</p><h5>Notifikasi</h5></div><span class="unread-badge"><?= count($notifications) ?></span></div><div class="activity-list"><?php if($notifications): ?><?php foreach($notifications as $n): ?><div class="activity-item"><span class="activity-dot"><i class="bi bi-bell"></i></span><div><strong><?= esc($n['action']) ?></strong><small><?= date('d M Y, H:i',strtotime($n['created_at'])) ?></small></div></div><?php endforeach ?><?php else:?><div class="activity-item"><span class="activity-dot"><i class="bi bi-calendar-plus"></i></span><div><strong>Acara siap dikelola</strong><small>Buat Draft atau kelola tiket</small></div></div><div class="activity-item"><span class="activity-dot"><i class="bi bi-check2-circle"></i></span><div><strong>Laporan check-in tersedia</strong><small>Pantau peserta yang hadir</small></div></div><?php endif ?></div></aside>
        </div>
        <div class="dashboard-grid lower">
            <section class="panel panel-wide"><div class="panel-head"><div><p class="panel-kicker">Agenda</p><h5>Acara Mendatang</h5></div><a href="<?= site_url($role==='admin'?'/admin/events':'/organizer/events') ?>">Lihat semua</a></div><div class="table-responsive"><table class="table app-table"><thead><tr><th>Acara</th><th>Tanggal</th><th>Lokasi</th><th>Status</th><th></th></tr></thead><tbody><?php foreach(array_slice($upcoming,0,5) as $e): ?><tr><td><div class="table-primary"><span class="table-icon"><i class="bi bi-calendar3"></i></span><div><strong><?= esc($e['title']) ?></strong><small><?= esc($e['timezone']) ?></small></div></div></td><td><?= date('d M Y, H:i',strtotime($e['starts_at'])) ?></td><td><?= esc($e['venue']) ?></td><td><span class="status <?= strtolower($e['status']) ?>"><?= esc($e['status']) ?></span></td><td><a class="btn btn-sm btn-light" href="<?= site_url($role==='admin'?'/admin/events':'/organizer/events') ?>">Kelola</a></td></tr><?php endforeach ?><?php if(!$upcoming): ?><tr><td colspan="5"><div class="empty-table"><i class="bi bi-calendar2-x"></i><strong>Belum ada acara mendatang</strong></div></td></tr><?php endif ?></tbody></table></div></section>
        </div>
    </main>
</div>
<?= $this->endSection() ?>
