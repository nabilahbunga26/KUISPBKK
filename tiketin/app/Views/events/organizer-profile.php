<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<section class="event-detail-page">
    <div class="container" style="max-width:1080px">
        <nav class="detail-breadcrumb"><a href="<?= site_url('/events') ?>"><i class="bi bi-arrow-left"></i>Semua acara</a></nav>
        <div class="organizer-profile-hero">
            <div class="organizer-profile-cover"></div>
            <div class="organizer-profile-content">
                <?php if (!empty($organizer['avatar'])): ?><img class="organizer-profile-avatar" src="<?= site_url('/organizers/'.$organizer['id'].'/avatar') ?>" alt="Foto profil <?= esc($organizer['name']) ?>">
                <?php else: ?><span class="organizer-profile-avatar"><?= esc(strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/','',$organizer['name']) ?: 'O',0,1))) ?></span><?php endif ?>
                <div class="organizer-profile-name"><span class="organizer-profile-label"><i class="bi bi-patch-check-fill"></i>Penyelenggara Terverifikasi</span><h1><?= esc($organizer['name']) ?></h1><p>Produksi acara, workshop, festival, dan pengalaman komunitas bersama TIKETIN.</p></div>
            </div>
        </div>
        <div class="organizer-profile-grid">
            <main>
                <div class="detail-section mb-3"><div class="panel-head"><div><p class="panel-kicker">Profil penyelenggara</p><h3 class="mb-0">Tentang</h3></div></div><p class="text-muted mb-0">Penyelenggara ini mengelola dan mempublikasikan acara melalui platform TIKETIN. Informasi harga, jadwal, lokasi, serta kategori tiket selalu ditampilkan pada masing-masing acara.</p></div>
                <div class="detail-section"><div class="panel-head"><div><p class="panel-kicker">Acara publik</p><h3 class="mb-0">Acara dari <?= esc($organizer['name']) ?></h3></div><span class="status published"><?= $stats['events'] ?> acara</span></div>
                    <div class="organizer-event-grid"><?php foreach($events as $event): ?><a class="organizer-event-card" href="<?= site_url('/events/'.$event['slug']) ?>"><img src="<?= esc($event['poster']) ?>" alt="<?= esc($event['title']) ?>"><div><span><?= esc($event['category_name']) ?></span><h5><?= esc($event['title']) ?></h5><small><i class="bi bi-calendar3"></i><?= date('d M Y',strtotime($event['starts_at'])) ?></small><small><i class="bi bi-geo-alt"></i><?= esc($event['venue']) ?></small></div></a><?php endforeach ?><?php if(!$events): ?><div class="empty-state w-100"><i class="bi bi-calendar2-x d-block"></i><h5>Belum ada acara publik</h5></div><?php endif ?></div>
                </div>
            </main>
            <aside>
                <div class="detail-card organizer-profile-stats"><h5>Ringkasan</h5><div><span>Acara Publik</span><strong><?= $stats['events'] ?></strong></div><div><span>Kategori</span><strong><?= $stats['categories'] ?></strong></div><div><span>Bergabung</span><strong><?= $stats['membersince'] ?></strong></div><div><span>Status</span><strong class="text-success">Terverifikasi</strong></div></div>
            </aside>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
