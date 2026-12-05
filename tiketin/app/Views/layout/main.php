<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'TIKETIN') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/ticketin.css?v='.filemtime(FCPATH.'assets/css/ticketin.css')) ?>" rel="stylesheet">
</head>
<body>
<header class="topbar">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="brand" href="<?= site_url('/') ?>"><img src="<?= base_url('assets/ticketin-logo.png') ?>" alt="TIKETIN" class="brand-logo"></a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="mainNav">
                <div class="navbar-nav mx-auto nav-main">
                    <a class="nav-link" href="<?= site_url('/') ?>">Beranda</a>
                    <a class="nav-link" href="<?= site_url('/events') ?>">Cari Acara</a>
                </div>
                <div class="nav-actions">
                    <?php if (session()->get('logged_in')): ?>
                        <?php $dashboard = match(session()->get('role')) {
                            'admin' => '/admin/dashboard', 'organizer' => '/organizer/dashboard',
                            'officer' => '/officer/dashboard', default => '/customer/dashboard'};
                        ?>
                        <a class="btn btn-pink" href="<?= site_url($dashboard) ?>">Dashboard</a>
                        <a class="btn btn-outline-pink" href="<?= site_url('/profile') ?>"><i class="bi bi-person-circle me-1"></i>Akun</a>
                        <?php if (in_array(session()->get('role'), ['customer', 'admin', 'officer'], true)): ?>
                            <a class="icon-btn d-inline-flex align-items-center justify-content-center" href="<?= site_url('/support') ?>" title="Pusat bantuan" aria-label="Pusat bantuan"><i class="bi bi-chat-dots"></i></a>
                        <?php endif ?>
                        <form action="<?= site_url('/logout') ?>" method="post" class="d-inline"><?= csrf_field() ?><button class="icon-btn" title="Keluar"><i class="bi bi-box-arrow-right"></i></button></form>
                    <?php else: ?>
                        <a class="btn btn-outline-pink" href="<?= site_url('/login') ?>">Masuk</a>
                        <a class="btn btn-pink" href="<?= site_url('/register') ?>">Daftar</a>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </nav>
</header>
<?php if ($msg = session()->getFlashdata('success')): ?><div class="container mt-3"><div class="alert alert-success"><?= esc($msg) ?></div></div><?php endif ?>
<?php if ($msg = session()->getFlashdata('error')): ?><div class="container mt-3"><div class="alert alert-danger"><?= esc($msg) ?></div></div><?php endif ?>
<?php
$currentPath = '/' . trim(service('uri')->getPath(), '/');
$currentRole = (string) session()->get('role');
$hasOwnSidebar = in_array($currentPath, ['/customer/dashboard', '/customer/bookings', '/organizer/dashboard', '/admin/dashboard'], true);
$useWorkspaceSidebar = session()->get('logged_in')
    && !$hasOwnSidebar
    && (str_starts_with($currentPath, '/customer/')
        || str_starts_with($currentPath, '/organizer/')
        || str_starts_with($currentPath, '/officer/')
        || str_starts_with($currentPath, '/admin/')
        || str_starts_with($currentPath, '/support')
        || ($currentRole === 'customer' && ($currentPath === '/events' || str_starts_with($currentPath, '/events/')))
        || $currentPath === '/profile');
$workspaceLinks = match ($currentRole) {
    'admin' => [
        ['/admin/dashboard', 'Ringkasan', 'bi-grid-1x2'],
        ['/admin/users', 'Pengguna', 'bi-people'],
        ['/admin/events', 'Moderasi Acara', 'bi-calendar-check'],
        ['/admin/reports', 'Laporan', 'bi-bar-chart'],
        ['/support', 'Pusat Bantuan', 'bi-chat-dots'],
    ],
    'organizer' => [
        ['/organizer/dashboard', 'Ringkasan', 'bi-grid-1x2'],
        ['/organizer/events', 'Acara Saya', 'bi-calendar-event'],
        ['/organizer/tickets', 'Kategori Tiket', 'bi-ticket-detailed'],
        ['/organizer/bookings', 'Pemesanan', 'bi-receipt-cutoff'],
        ['/organizer/attendees', 'Peserta', 'bi-people'],
    ],
    'officer' => [
        ['/officer/dashboard', 'Ringkasan', 'bi-grid-1x2'],
        ['/officer/check-in', 'Check-in Tiket', 'bi-qr-code-scan'],
        ['/support', 'Bantuan Customer', 'bi-chat-dots'],
    ],
    default => [
        ['/customer/dashboard', 'Ringkasan', 'bi-grid-1x2'],
        ['/customer/bookings', 'Pesanan', 'bi-receipt'],
        ['/customer/tickets', 'Tiket Saya', 'bi-ticket-perforated'],
        ['/events', 'Jelajahi Acara', 'bi-calendar2-week'],
        ['/support', 'Pusat Bantuan', 'bi-chat-dots'],
    ],
};
$workspaceLinks[] = ['/profile', 'Profil Akun', 'bi-person-circle'];
?>
<?php if ($useWorkspaceSidebar): ?>
    <div class="app-shell shared-app-shell">
        <aside class="app-sidebar shared-app-sidebar">
            <a class="sidebar-brand" href="<?= site_url('/') ?>"><img src="<?= base_url('assets/ticketin-logo.png') ?>" alt="TIKETIN" class="sidebar-brand-logo"></a>
            <nav class="sidebar-nav">
                <?php foreach ($workspaceLinks as [$href, $label, $icon]): ?>
                    <?php $active = $href === '/profile' ? $currentPath === '/profile' : ($href === '/support' ? str_starts_with($currentPath, '/support') : ($currentPath === $href || str_starts_with($currentPath, $href . '/'))); ?>
                    <a class="<?= $active ? 'active' : '' ?>" href="<?= site_url($href) ?>"><i class="bi <?= esc($icon) ?>"></i><span><?= esc($label) ?></span></a>
                <?php endforeach ?>
            </nav>
            <a class="sidebar-user shared-sidebar-user" href="<?= site_url('/profile') ?>">
                <span class="sidebar-avatar"><?= esc(strtoupper(substr(session()->get('name') ?: 'U', 0, 1))) ?></span>
                <span class="sidebar-user-copy"><strong><?= esc(session()->get('name')) ?></strong><small><?= esc(ucfirst($currentRole)) ?> · Profil</small></span>
            </a>
        </aside>
        <main class="app-content shared-app-content">
            <?= $this->renderSection('content') ?>
        </main>
    </div>
<?php else: ?>
<?= $this->renderSection('content') ?>
<?php endif ?>
<div class="local-clock-bar">
    <div class="container local-clock-content">
        <div class="local-clock-date"><i class="bi bi-calendar3"></i><time id="deviceLocalDate">Memuat tanggal lokal…</time></div>
        <div class="local-clock-time"><span class="local-clock-live-dot"></span><time id="deviceLocalTime">--:--:--</time><span id="deviceLocalTimezone">Zona waktu perangkat</span></div>
    </div>
</div>
<footer class="footer">
    <div class="container">
        <div class="footer-main">
            <div class="footer-about">
                <a class="brand" href="<?= site_url('/') ?>"><img src="<?= base_url('assets/ticketin-logo.png') ?>" alt="TIKETIN" class="brand-logo footer-logo"></a>
                <p>Temukan acara, pesan tiket, dan nikmati pengalaman seru bersama TIKETIN. Semua kebutuhan event dalam satu tempat.</p>
                <span class="footer-trust"><i class="bi bi-shield-check"></i> Platform tiket acara yang praktis</span>
            </div>
            <div class="footer-link-column">
                <h3>Jelajahi</h3>
                <a href="<?= site_url('/events') ?>">Cari semua acara</a>
                <a href="<?= site_url('/events?category='.urlencode('Konser')) ?>">Konser & festival</a>
                <a href="<?= site_url('/events?category='.urlencode('Seminar')) ?>">Seminar & workshop</a>
            </div>
            <div class="footer-link-column">
                <h3>Layanan</h3>
                <a href="<?= site_url('/events') ?>">Cara menemukan acara</a>
                <?php if (session()->get('logged_in') && in_array(session()->get('role'), ['customer', 'admin', 'officer'], true)): ?>
                    <a href="<?= site_url('/support') ?>">Pusat bantuan</a>
                <?php elseif (session()->get('role') === 'organizer'): ?>
                    <a href="<?= site_url('/organizer/events') ?>">Kelola acara</a>
                <?php else: ?>
                    <a href="<?= site_url('/login') ?>">Masuk untuk bantuan</a>
                <?php endif ?>
                <?php if (session()->get('logged_in')): ?>
                    <a href="<?= site_url('/profile') ?>">Profil akun</a>
                <?php else: ?>
                    <a href="<?= site_url('/register') ?>">Buat akun TIKETIN</a>
                <?php endif ?>
            </div>
            <div class="footer-link-column footer-contact">
                <h3>Kantor TIKETIN</h3>
                <span><i class="bi bi-geo-alt-fill"></i> South Jakarta Mayor Office</span>
                <a class="footer-address-link" href="https://share.google/n6eZdFnm4qfQIvPOR" target="_blank" rel="noopener noreferrer">
                    Jl. Prapanca Raya No. 9, RT.1/RW.1, Petogogan, Kecamatan Kebayoran Baru, Kota Jakarta Selatan, DKI Jakarta 12170
                    <span>Lihat lokasi di Google Maps <i class="bi bi-box-arrow-up-right"></i></span>
                </a>
                <a class="footer-social-link" href="https://www.instagram.com/tiketin.id/" target="_blank" rel="noopener noreferrer">
                    <img src="<?= base_url('assets/instagram.svg') ?>" alt="" width="18" height="18">
                    <span>@tiketin.id</span>
                    <i class="bi bi-box-arrow-up-right"></i>
                </a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <time id="deviceLocalYear"><?= date('Y') ?></time> TIKETIN. Hak cipta dilindungi.</span>
            <span class="footer-bottom-note"><i class="bi bi-clock-history"></i> Jam dan tanggal mengikuti perangkat Anda.</span>
            <a href="<?= site_url('/') ?>">Kembali ke beranda <i class="bi bi-arrow-up-right"></i></a>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
    const dateElement = document.getElementById('deviceLocalDate');
    const timeElement = document.getElementById('deviceLocalTime');
    const zoneElement = document.getElementById('deviceLocalTimezone');
    const yearElement = document.getElementById('deviceLocalYear');
    const localDateTimes = document.querySelectorAll('time[data-local-datetime]');
    const locale = navigator.language || 'id-ID';
    const timeZone = Intl.DateTimeFormat().resolvedOptions().timeZone;
    const dateFormatter = new Intl.DateTimeFormat(locale, {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        timeZone
    });
    const timeFormatter = new Intl.DateTimeFormat(locale, {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hourCycle: 'h23',
        timeZone
    });
    const bookingDateFormatter = new Intl.DateTimeFormat(locale, {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        timeZone
    });
    const updateDeviceClock = () => {
        const now = new Date();
        if (dateElement) dateElement.textContent = dateFormatter.format(now);
        if (timeElement) timeElement.textContent = timeFormatter.format(now);
        if (zoneElement) zoneElement.textContent = timeZone.replaceAll('_', ' ');
        if (yearElement) yearElement.textContent = String(now.getFullYear());
    };
    const updateLocalDateTimes = () => {
        localDateTimes.forEach((element) => {
            const date = new Date(element.dateTime);
            if (!Number.isNaN(date.getTime())) {
                element.textContent = bookingDateFormatter.format(date);
                element.title = dateFormatter.format(date) + ' · ' + timeFormatter.format(date) + ' (' + timeZone + ')';
            }
        });
    };
    updateDeviceClock();
    updateLocalDateTimes();
    window.setInterval(updateDeviceClock, 1000);
})();
</script>
</body>
</html>
