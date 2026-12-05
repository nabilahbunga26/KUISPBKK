<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 18px; }
        body { font-family: DejaVu Sans, sans-serif; color:#302a35; font-size:10px; }
        .header { height:70px; border-bottom:3px solid #f36ba6; }
        .brand { float:left; }
        .brand img { height:52px; }
        .paid { float:right; margin-top:10px; background:#e8f7ef; color:#258252; padding:7px 14px; border-radius:16px; font-weight:bold; }
        .event { margin:14px 0; border:1px solid #f1dde7; border-radius:10px; overflow:hidden; background:#fffafd; }
        .event img { width:190px; height:118px; float:left; object-fit:cover; }
        .event-info { margin-left:205px; padding:12px 12px 10px 0; min-height:96px; }
        .event-info small { color:#d94a88; font-weight:bold; }
        .event-info h1 { font-size:17px; margin:5px 0 8px; }
        .event-info div { margin:3px 0; color:#7c7480; }
        .clear { clear:both; }
        .section { margin-top:12px; }
        .section h2 { font-size:12px; border-bottom:1px solid #eee6ea; padding-bottom:6px; margin-bottom:7px; }
        .grid { width:100%; border-collapse:collapse; }
        .grid td { width:50%; border-bottom:1px solid #f4edf0; padding:7px 5px; vertical-align:top; }
        .grid small { display:block; color:#7c7480; margin-bottom:3px; }
        .grid strong { font-size:10px; }
        .items { width:100%; border-collapse:collapse; }
        .items th { background:#faf7f9; text-align:left; padding:7px; }
        .items td { border-bottom:1px solid #eee6ea; padding:7px; }
        .total { width:260px; margin:8px 0 0 auto; text-align:right; }
        .total div { padding:3px 0; }
        .total strong { color:#d94a88; font-size:13px; }
        .ticket { width:100%; border-collapse:collapse; }
        .ticket td { border-bottom:1px solid #eee6ea; padding:7px; }
        .demo { margin-top:12px; background:#fff4dd; color:#866f4d; border-radius:8px; padding:8px; }
        .footer { margin-top:12px; border-top:1px solid #eee6ea; padding-top:7px; text-align:center; color:#7c7480; font-size:8px; }
    </style>
</head>
<body>
<?php
$slug = db_connect()->table('events')->select('slug')->where('id',$receipt['event']['id'])->get()->getRowArray()['slug'] ?? '';
$posterPath = FCPATH.'assets/posters/'.$slug.'.jpg';
if (!is_file($posterPath) && $slug === 'future-learners-education-fair') {
    $posterPath = FCPATH.'assets/posters/education-future-career-day.jpg';
}
$posterUrl = is_file($posterPath) ? 'data:image/jpeg;base64,'.base64_encode(file_get_contents($posterPath)) : '';
$logoPath = FCPATH.'assets/ticketin-logo.png';
$logoUrl = is_file($logoPath) ? 'data:image/png;base64,'.base64_encode(file_get_contents($logoPath)) : '';
?>
<div class="header">
    <div class="brand"><img src="<?= esc($logoUrl) ?>" alt="TIKETIN"></div>
    <span class="paid">PAID</span>
    <div class="clear"></div>
</div>
<div class="event">
    <?php if($posterUrl): ?><img src="<?= esc($posterUrl) ?>" alt="<?= esc($receipt['event']['title']) ?>"><?php endif ?>
    <div class="event-info">
        <small>BUKTI PEMBAYARAN / <?= esc($receipt['booking']['code']) ?></small>
        <h1><?= esc($receipt['event']['title']) ?></h1>
        <div><?= date('d M Y, H:i',strtotime($receipt['event']['starts_at'])) ?> WIB</div>
        <div><?= esc($receipt['event']['venue']) ?></div>
        <div><?= esc($receipt['event']['address']) ?></div>
    </div>
    <div class="clear"></div>
</div>
<div class="section">
    <h2>Informasi Pembayaran</h2>
    <table class="grid">
        <tr>
            <td><small>Nama Customer</small><strong><?= esc($receipt['customer']['name']) ?></strong></td>
            <td><small>Email Customer</small><strong><?= esc($receipt['customer']['email']) ?></strong></td>
        </tr>
        <tr>
            <td><small>Metode Pembayaran</small><strong><?= esc($receipt['payment']['payment_type']==='bank'?'Transfer Bank':'E-Wallet') ?></strong></td>
            <td><small><?= esc($receipt['payment']['payment_type']==='bank'?'Bank / Virtual Account':'Metode / Akun') ?></small><strong><?= esc($receipt['payment']['payment_name']) ?> · <?= esc($receipt['payment']['account_number']) ?></strong></td>
        </tr>
        <tr>
            <td><small>Nomor Pembayaran</small><strong><?= esc($receipt['payment']['payment_reference'] ?: $receipt['payment']['provider_reference']) ?></strong></td>
            <td><small>Waktu Pembayaran</small><strong><?= date('d M Y, H:i:s',strtotime($receipt['payment']['paid_at'])) ?> WIB</strong></td>
        </tr>
    </table>
</div>
<div class="section">
    <h2>Rincian Pesanan</h2>
    <table class="items">
        <thead><tr><th>Kategori</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead>
        <tbody>
        <?php foreach($receipt['items'] as $item): ?>
            <tr><td><?= esc($item['category_name_snapshot']) ?></td><td><?= $item['quantity'] ?></td><td>Rp <?= number_format($item['unit_price_snapshot'],0,",",".") ?></td><td>Rp <?= number_format($item['subtotal'],0,",",".") ?></td></tr>
        <?php endforeach ?>
        </tbody>
    </table>
    <div class="total">
        <div>Subtotal Rp <?= number_format($receipt['booking']['subtotal'],0,",",".") ?></div>
        <div>Biaya layanan Rp <?= number_format($receipt['booking']['fee'],0,",",".") ?></div>
        <div>Pajak Rp <?= number_format($receipt['booking']['tax'],0,",",".") ?></div>
        <div>Diskon Rp <?= number_format($receipt['booking']['discount'],0,",",".") ?></div>
        <div><strong>Total Dibayar Rp <?= number_format($receipt['booking']['total'],0,",",".") ?></strong></div>
    </div>
</div>
<div class="section">
    <h2>E-Ticket Individual</h2>
    <table class="ticket">
        <?php foreach($receipt['tickets'] as $ticket): ?>
            <tr><td><?= esc($ticket['attendee_name']) ?></td><td><strong><?= esc($ticket['ticket_code']) ?></strong></td><td><?= esc($ticket['status']) ?></td></tr>
        <?php endforeach ?>
    </table>
</div>
<div class="demo">Dokumen ini merupakan bukti pembayaran demo. Tidak ada dana nyata yang dipindahkan atau diterima provider.</div>
<div class="footer">TIKETIN · Bukti pembayaran terpisah dari e-ticket · Disusun otomatis pada <?= date('d M Y H:i:s') ?> WIB</div>
</body>
</html>
