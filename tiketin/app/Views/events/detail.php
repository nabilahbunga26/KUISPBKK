<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<section class="event-detail-page">
    <div class="container">
        <nav class="detail-breadcrumb"><a href="<?= site_url('/events') ?>"><i class="bi bi-arrow-left"></i>Kembali</a><span><i class="bi bi-chevron-right"></i></span><a href="<?= site_url('/events?category='.urlencode($event['category_name'])) ?>"><?= esc($event['category_name']) ?></a></nav>
        <div class="detail-hero-large">
            <img src="<?= esc($event['poster']) ?>" alt="<?= esc($event['title']) ?>">
            <div class="detail-hero-overlay"></div>
            <div class="detail-hero-content"><span class="hero-category"><?= esc($event['category_name']) ?></span><h1><?= esc($event['title']) ?></h1><div class="hero-meta"><span><i class="bi bi-calendar3"></i><?= date('l, d M Y',strtotime($event['starts_at'])) ?></span><span><i class="bi bi-clock"></i><?= date('H:i',strtotime($event['starts_at'])) ?>–<?= date('H:i',strtotime($event['ends_at'])) ?> WIB</span><span><i class="bi bi-geo-alt"></i><?= esc($event['venue']) ?></span></div></div>
            <button class="hero-share" title="Bagikan acara"><i class="bi bi-share"></i></button>
        </div>
        <div class="detail-layout-large">
            <main class="detail-main">
                <section class="detail-section"><p class="eyebrow mb-2">Tentang acara</p><h2><?= esc($event['title']) ?></h2><p class="detail-description"><?= esc($event['description']) ?></p></section>
                <section class="detail-section"><h3>Informasi Acara</h3><div class="info-grid">
                    <div class="info-item"><span><i class="bi bi-calendar2-week"></i></span><div><small>Tanggal</small><strong><?= date('d F Y',strtotime($event['starts_at'])) ?></strong></div></div>
                    <div class="info-item"><span><i class="bi bi-clock"></i></span><div><small>Waktu</small><strong><?= date('H:i',strtotime($event['starts_at'])) ?>–<?= date('H:i',strtotime($event['ends_at'])) ?> WIB</strong></div></div>
                    <div class="info-item"><span><i class="bi bi-geo-alt"></i></span><div><small>Lokasi</small><strong><?= esc($event['venue']) ?></strong></div></div>
                    <div class="info-item"><span><i class="bi bi-globe2"></i></span><div><small>Zona Waktu</small><strong><?= esc($event['timezone']) ?></strong></div></div>
                </div></section>
                <section class="detail-section"><h3>Lokasi Acara</h3><div class="venue-card"><div class="venue-icon"><i class="bi bi-geo-alt-fill"></i></div><div><strong><?= esc($event['venue']) ?></strong><span><?= esc($event['address']) ?></span></div><a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($event['address']) ?>" target="_blank" rel="noopener">Lihat peta<i class="bi bi-box-arrow-up-right"></i></a></div></section>
                <section class="detail-section"><h3>Penyelenggara</h3><div class="organizer-card"><span class="organizer-avatar"><?= esc(substr($event['organizer_name'],0,1)) ?></span><div><small>Penyelenggara</small><strong><?= esc($event['organizer_name']) ?></strong><span><i class="bi bi-patch-check-fill"></i> Terverifikasi oleh TIKETIN</span></div><a class="btn btn-light" href="<?= site_url('/organizers/'.$event['organizer_id']) ?>">Lihat profil</a></div></section>
                <section class="detail-section"><h3>Syarat & Ketentuan</h3><div class="terms-list"><div><i class="bi bi-check-circle"></i><span>Tiket hanya berlaku untuk satu peserta dan satu kali check-in.</span></div><div><i class="bi bi-check-circle"></i><span>E-tiket dan QR dapat diakses dari akun setelah pembayaran terverifikasi.</span></div><div><i class="bi bi-check-circle"></i><span>Pembatalan dan refund mengikuti kebijakan penyelenggara.</span></div><div><i class="bi bi-check-circle"></i><span>Lokasi dan jadwal dapat berubah; peserta akan mendapat pembaruan melalui dashboard.</span></div></div></section>
                <section class="detail-section"><h3>Fasilitas & Kebijakan</h3><div class="amenity-grid"><span><i class="bi bi-wifi"></i>Area Wi-Fi</span><span><i class="bi bi-cup-straw"></i>Food & Beverage</span><span><i class="bi bi-universal-access"></i>Aksesibilitas</span><span><i class="bi bi-shield-check"></i>Area Aman</span><span><i class="bi bi-bag-check"></i>Official Merchandise</span><span><i class="bi bi-camera"></i>Dokumentasi</span></div></section>
            </main>
            <aside class="detail-purchase"><div class="purchase-card"><div class="purchase-title"><p class="eyebrow mb-1">Mulai dari</p><strong><?= count($tickets)?'Rp '.number_format(min(array_column($tickets,'price')),0,",","."):'Belum tersedia' ?></strong></div><div class="purchase-divider"></div><p class="purchase-label">Pilih kategori tiket</p><?php foreach($tickets as $ticket): ?><?php if((int)$ticket['status']===1): ?><label class="ticket-choice"><input type="radio" name="ticket_choice" value="<?= $ticket['id'] ?>" <?= $ticket===reset($tickets)?'checked':'' ?>><span class="ticket-radio"></span><span class="ticket-choice-info"><strong><?= esc($ticket['name']) ?></strong><small><?= esc($ticket['description']) ?></small><small>Sisa <?= max(0,(int)$ticket['quota']-(int)$ticket['reserved_qty']-(int)$ticket['sold_qty']) ?> tiket</small></span><strong class="ticket-choice-price">Rp <?= number_format($ticket['price'],0,",",".") ?></strong></label><?php endif ?><?php endforeach ?>
                <?php if(session()->get('logged_in')): ?><form id="bookingForm" method="post" action="<?= site_url('/customer/bookings') ?>"><?= csrf_field() ?><input type="hidden" name="event_id" value="<?= $event['id'] ?>"><input type="hidden" name="ticket_category_id" id="selectedTicketCategory" value="<?= $tickets[0]['id'] ?? '' ?>"><label class="purchase-label mt-3">Jumlah tiket</label><div class="quantity-control"><button type="button" id="qtyMinus" aria-label="Kurangi">−</button><input type="number" name="quantity" id="ticketQuantity" value="1" min="1" max="5" readonly><button type="button" id="qtyPlus" aria-label="Tambah">+</button></div><button class="btn btn-pink w-100 purchase-button">Pesan Sekarang<i class="bi bi-arrow-right"></i></button></form><?php else:?><a class="btn btn-pink w-100 purchase-button" href="<?= site_url('/login') ?>">Masuk untuk Memesan<i class="bi bi-arrow-right"></i></a><?php endif ?><div class="purchase-safe"><i class="bi bi-shield-check"></i><span>Transaksi diamankan<br><small>Booking kedaluwarsa dalam 15 menit</small></span></div></div></aside>
        </div>
    </div>
</section>
<script>
document.querySelectorAll('input[name=ticket_choice]').forEach(input=>input.addEventListener('change',()=>document.getElementById('selectedTicketCategory').value=input.value));
const quantity=document.getElementById('ticketQuantity');
document.getElementById('qtyPlus')?.addEventListener('click',()=>quantity.value=Math.min(5,Number(quantity.value)+1));
document.getElementById('qtyMinus')?.addEventListener('click',()=>quantity.value=Math.max(1,Number(quantity.value)-1));
</script>
<?= $this->endSection() ?>
