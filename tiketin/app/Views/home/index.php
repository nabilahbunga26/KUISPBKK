<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<section class="hero landing-hero">
    <div class="container hero-inner">
        <div class="hero-copy">
            <div class="hero-badge"><span></span>Platform tiket acara terpercaya</div>
            <p class="eyebrow">Temukan pengalaman baru</p>
            <h1>Acara seru,<br><span>tinggal pilih.</span></h1>
            <p>Dapatkan tiket acara favoritmu dengan mudah, aman, dan praktis. Semua ada di satu tempat.</p>
            <form class="search-panel" action="<?= site_url('/events') ?>">
                <div class="search-field"><i class="bi bi-search"></i><input name="q" placeholder="Cari nama acara" aria-label="Cari nama acara"></div>
                <div class="search-field"><i class="bi bi-geo-alt"></i><input name="location" placeholder="Lokasi" aria-label="Lokasi acara"></div>
                <button class="btn btn-pink">Cari Acara</button>
            </form>
            <div class="hero-trust"><span><i class="bi bi-shield-check"></i>Pembayaran aman</span><span><i class="bi bi-ticket-perforated"></i>E-ticket digital</span><span><i class="bi bi-qr-code-scan"></i>Check-in cepat</span></div>
        </div>
        <div class="hero-art landing-art" aria-hidden="true">
            <?php if(!empty($events)): ?><div class="mini-poster poster-a"><img src="<?= esc($events[0]['poster']) ?>" alt=""></div><?php endif ?>
            <?php if(!empty($events[1])): ?><div class="mini-poster poster-b"><img src="<?= esc($events[1]['poster']) ?>" alt=""></div><?php endif ?>
            <div class="hero-floating-card"><span class="hero-floating-icon"><i class="bi bi-people-fill"></i></span><div><strong><?= number_format($stats['customers']) ?>+</strong><small>Pengguna terdaftar</small></div></div>
            <div class="hero-floating-ticket"><i class="bi bi-ticket-perforated-fill"></i><span>E-TICKET</span></div>
        </div>
    </div>
</section>

<section class="trust-strip">
    <div class="container"><div class="trust-grid">
        <div><strong><?= number_format($stats['events']) ?>+</strong><span>Acara aktif</span></div>
        <div><strong><?= number_format($stats['customers']) ?>+</strong><span>Pengguna terdaftar</span></div>
        <div><strong><?= number_format($stats['tickets']) ?>+</strong><span>Tiket terjual</span></div>
        <div><strong><?= number_format($stats['categories']) ?></strong><span>Kategori pilihan</span></div>
    </div></div>
</section>

<section class="section-pad category-section">
    <div class="container">
        <div class="section-head"><div><p class="eyebrow mb-1">Jelajahi</p><h2>Kategori Populer</h2><small>Temukan pengalaman sesuai minatmu.</small></div><a class="text-link" href="<?= site_url('/events') ?>">Lihat semua kategori <i class="bi bi-arrow-right"></i></a></div>
        <div class="category-row expanded">
            <?php $icons=['Konser'=>'music-note-beamed','Festival'=>'stars','Seminar'=>'mic','Workshop'=>'tools','Pameran'=>'palette','Komunitas'=>'people','Olahraga'=>'trophy','Pendidikan'=>'mortarboard','Kuliner'=>'cup-straw','Teater'=>'mask','Kelas Kreatif'=>'brush','Bisnis'=>'briefcase']; foreach($categories as $category): ?>
            <a class="category-card" href="<?= site_url('/events?category='.urlencode($category['name'])) ?>">
                <div class="category-icon"><i class="bi bi-<?= esc($icons[$category['name']]??'calendar-event') ?>"></i></div><strong><?= esc($category['name']) ?></strong><small>Jelajahi acara</small>
            </a>
            <?php endforeach ?>
        </div>
    </div>
</section>

<section class="section-pad pt-0">
    <div class="container">
        <div class="section-head"><div><p class="eyebrow mb-1">Paling diminati</p><h2>Acara Populer</h2><small>Acara yang paling banyak dicari dan dinantikan.</small></div><a class="text-link" href="<?= site_url('/events') ?>">Lihat semua <i class="bi bi-arrow-right"></i></a></div>
        <div class="event-grid">
            <?php foreach($popular as $event): ?>
            <a class="event-card" href="<?= site_url('/events/'.rawurlencode($event['slug'])) ?>">
                <div class="event-cover"><img src="<?= esc($event['poster']) ?>" alt="<?= esc($event['title']) ?>"><div class="event-date"><strong><?= date('d',strtotime($event['starts_at'])) ?></strong><span><?= strtoupper(date('M',strtotime($event['starts_at']))) ?></span></div><span class="event-status-badge"><?= esc($event['category_name']) ?></span></div>
                <div class="event-body"><span class="event-category"><?= esc($event['category_name']) ?></span><h3><?= esc($event['title']) ?></h3><div class="event-meta"><i class="bi bi-calendar3"></i><?= date('d M Y',strtotime($event['starts_at'])) ?></div><div class="event-meta"><i class="bi bi-geo-alt"></i><?= esc($event['venue']) ?></div></div>
            </a>
            <?php endforeach ?>
        </div>
    </div>
</section>

<section class="how-section section-pad">
    <div class="container">
        <div class="section-head centered"><div><p class="eyebrow mb-1">Mudah & cepat</p><h2>Pesan Tiket dalam 3 Langkah</h2><small>Dari pencarian sampai check-in, semuanya dalam satu aplikasi.</small></div></div>
        <div class="steps-grid">
            <div class="step-card"><div class="step-number">01</div><span class="step-icon"><i class="bi bi-search-heart"></i></span><h3>Temukan Acara</h3><p>Cari berdasarkan kategori, nama acara, tanggal, atau lokasi yang kamu inginkan.</p></div>
            <div class="step-card featured"><div class="step-number">02</div><span class="step-icon"><i class="bi bi-credit-card-2-front"></i></span><h3>Pilih & Bayar</h3><p>Pilih kategori tiket dan bayar melalui bank, e-wallet, atau QRIS secara aman.</p></div>
            <div class="step-card"><div class="step-number">03</div><span class="step-icon"><i class="bi bi-qr-code"></i></span><h3>Scan & Nikmati</h3><p>E-ticket individual dan QR unik langsung siap digunakan saat check-in acara.</p></div>
        </div>
    </div>
</section>

<section class="section-pad benefits-section">
    <div class="container">
        <div class="benefit-layout">
            <div class="benefit-copy"><p class="eyebrow mb-2">Kenapa TIKETIN</p><h2>Semua pengalaman,<br><span>lebih mudah.</span></h2><p>TIKETIN menghubungkan calon peserta, penyelenggara, dan petugas dalam satu platform tiket yang transparan dan mudah digunakan.</p>
                <div class="benefit-list"><div><span><i class="bi bi-shield-lock"></i></span><div><strong>Pembayaran Terjamin</strong><small>Proses status pembayaran terverifikasi sebelum tiket diterbitkan.</small></div></div><div><span><i class="bi bi-qr-code-scan"></i></span><div><strong>QR Check-in Aman</strong><small>Kode unik untuk setiap peserta dan validasi satu kali masuk.</small></div></div><div><span><i class="bi bi-clock-history"></i></span><div><strong>Reservasi Real-time</strong><small>Stok diperbarui langsung untuk mencegah overselling.</small></div></div><div><span><i class="bi bi-phone"></i></span><div><strong>Responsive & Praktis</strong><small>Pesan tiket kapan saja melalui perangkat desktop maupun mobile.</small></div></div></div>
            </div>
            <div class="benefit-visual"><div class="phone-card"><div class="phone-header"><span></span><span></span></div><div class="phone-ticket"><img src="<?= esc(!empty($events)?$events[0]['poster']:'') ?>" alt=""><div><small>E-TICKET INDIVIDUAL</small><strong>Pink Pop Festival</strong><span><i class="bi bi-geo-alt"></i>Jakarta Convention Hall</span></div></div><div class="phone-qr"><i class="bi bi-qr-code"></i></div><div class="phone-status"><i class="bi bi-check-circle-fill"></i>Valid untuk check-in</div></div><div class="benefit-badge badge-one"><i class="bi bi-shield-check"></i><div><strong>100%</strong><small>Tiket terverifikasi</small></div></div><div class="benefit-badge badge-two"><i class="bi bi-lightning-charge"></i><div><strong>&lt; 3 detik</strong><small>Validasi QR</small></div></div></div>
        </div>
    </div>
</section>

<section class="section-pad pt-0">
    <div class="container">
        <div class="section-head"><div><p class="eyebrow mb-1">Baru dirilis</p><h2>Acara Terbaru</h2><small>Jangan lewatkan pengalaman yang baru hadir di TIKETIN.</small></div><a class="text-link" href="<?= site_url('/events') ?>">Lihat kalender <i class="bi bi-arrow-right"></i></a></div>
        <div class="latest-grid"><?php foreach(array_slice($latest,0,4) as $event): ?><a class="latest-card" href="<?= site_url('/events/'.rawurlencode($event['slug'])) ?>"><img src="<?= esc($event['poster']) ?>" alt="<?= esc($event['title']) ?>"><div><span><?= esc($event['category_name']) ?></span><h3><?= esc($event['title']) ?></h3><small><i class="bi bi-calendar3"></i><?= date('d M Y',strtotime($event['starts_at'])) ?></small><small><i class="bi bi-geo-alt"></i><?= esc($event['venue']) ?></small></div></a><?php endforeach ?></div>
    </div>
</section>

<section class="testimonial-section section-pad">
    <div class="container">
        <div class="section-head centered"><div><p class="eyebrow mb-1">Cerita pengguna</p><h2>Pengalaman yang dipercaya</h2><small>Dari pelanggan dan penyelenggara yang menggunakan TIKETIN.</small></div></div>
        <div class="testimonial-grid">
            <article><div class="stars">★★★★★</div><p>“Pemesanan tiketnya sangat mudah. Dari memilih kategori sampai mendapatkan QR cuma butuh beberapa menit.”</p><div class="testimonial-user"><span>DP</span><div><strong>Dina Prameswari</strong><small>Customer TIKETIN</small></div></div></article>
            <article><div class="stars">★★★★★</div><p>“Dashboard membantu tim kami memantau penjualan, kuota, peserta, dan check-in dalam satu tempat.”</p><div class="testimonial-user"><span>RO</span><div><strong>Rina Organizer</strong><small>Event Organizer</small></div></div></article>
            <article><div class="stars">★★★★★</div><p>“Pemindaian QR cepat dan jelas. Petugas langsung mengetahui peserta serta status tiket dengan aman.”</p><div class="testimonial-user"><span>BS</span><div><strong>Bima Santoso</strong><small>Ticket Officer</small></div></div></article>
        </div>
    </div>
</section>

<section class="organizer-cta-section">
    <div class="container"><div class="organizer-cta"><div><p class="eyebrow text-white mb-2">Untuk penyelenggara</p><h2>Kelola acara, penjualan,<br>dan peserta dalam satu dashboard.</h2><p>Bangun pengalaman acara yang lebih teratur, transparan, dan profesional dengan TIKETIN.</p><div class="cta-actions"><a class="btn btn-light" href="<?= site_url('/login') ?>">Masuk Dashboard</a><a class="btn cta-link" href="<?= site_url('/register') ?>">Daftar sebagai Customer</a></div></div><div class="cta-dashboard-preview"><div class="preview-head"><span></span><span></span><span></span></div><div class="preview-body"><aside><b></b><i></i><i></i><i></i></aside><main><strong>Ringkasan Penjualan</strong><div class="preview-kpis"><span></span><span></span><span></span></div><div class="preview-chart"><i></i><i></i><i></i><i></i><i></i><i></i></div></main></div></div></div></div>
</section>

<section class="section-pad faq-section">
    <div class="container"><div class="faq-layout"><div><p class="eyebrow mb-2">Bantuan</p><h2>Pertanyaan yang<br>Sering Ditanyakan</h2><p>Temukan jawaban singkat sebelum memesan tiket atau mengelola acara.</p><a class="text-link" href="<?= site_url('/register') ?>">Belum punya akun? Daftar <i class="bi bi-arrow-right"></i></a></div><div class="accordion faq-accordion" id="faqAccordion">
        <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">Bagaimana cara memesan tiket?</button></h2><div id="faq1" class="accordion-collapse collapse show"><div class="accordion-body">Login, pilih acara dan kategori tiket, tentukan jumlah peserta, lalu selesaikan pembayaran. E-ticket akan tersedia setelah pembayaran terverifikasi.</div></div></div>
        <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">Berapa lama batas waktu pembayaran?</button></h2><div id="faq2" class="accordion-collapse collapse"><div class="accordion-body">Default batas pembayaran adalah 15 menit. Jika waktu habis, reservasi tiket dilepas dan status booking menjadi Expired.</div></div></div>
        <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">Apakah satu tiket bisa dipakai dua kali?</button></h2><div id="faq3" class="accordion-collapse collapse"><div class="accordion-body">Tidak. Setiap peserta memiliki e-ticket dan QR unik yang hanya dapat divalidasi satu kali.</div></div></div>
        <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">Di mana saya menemukan tiket saya?</button></h2><div id="faq4" class="accordion-collapse collapse"><div class="accordion-body">Tiket dapat dilihat, dicetak, atau disimpan dari menu “Tiket Saya” pada dashboard customer.</div></div></div>
    </div></div></div>
</section>

<section class="newsletter-section"><div class="container"><div class="newsletter-card"><div><p class="eyebrow mb-1">Update terbaru</p><h2>Jangan lewatkan acara seru.</h2><p>Dapatkan informasi event, promo, dan pengalaman baru langsung ke emailmu.</p></div><form class="newsletter-form" action="#"><input type="email" placeholder="Masukkan alamat email" aria-label="Email newsletter"><button class="btn btn-pink">Berlangganan</button></form></div></div></section>
<?= $this->endSection() ?>
