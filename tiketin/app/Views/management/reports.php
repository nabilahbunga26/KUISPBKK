<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<section class="section-pad">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div><p class="eyebrow mb-1">Analitik platform</p><h2>Laporan Transaksi</h2><p class="text-muted mb-0">Rekap booking, status pembayaran, dan pendapatan terverifikasi.</p></div>
            <a class="btn btn-pink" href="<?= site_url('/admin/reports/export'.($status!==''?'?status='.rawurlencode($status):'')) ?>"><i class="bi bi-file-earmark-spreadsheet me-2"></i>Unduh Excel Berwarna</a>
        </div>
        <div class="kpi-grid">
            <div class="kpi-card"><div class="kpi-icon pink"><i class="bi bi-receipt"></i></div><div><small>Total Booking</small><strong><?= number_format($totals['rows']) ?></strong><span>sesuai filter</span></div></div>
            <div class="kpi-card"><div class="kpi-icon green"><i class="bi bi-check-circle"></i></div><div><small>Booking Paid</small><strong><?= number_format($totals['paid']) ?></strong><span>terverifikasi</span></div></div>
            <div class="kpi-card"><div class="kpi-icon amber"><i class="bi bi-hourglass-split"></i></div><div><small>Menunggu</small><strong><?= number_format($totals['pending']) ?></strong><span>belum dibayar</span></div></div>
            <div class="kpi-card"><div class="kpi-icon blue"><i class="bi bi-cash-stack"></i></div><div><small>Pendapatan Paid</small><strong>Rp <?= number_format($totals['revenue'],0,",",".") ?></strong><span>pembayaran berhasil</span></div></div>
        </div>
        <div class="detail-card mt-4">
            <form method="get" class="d-flex flex-wrap justify-content-between gap-3 align-items-end mb-3">
                <div><label class="form-label" for="status-filter">Filter status booking</label><select class="form-select" id="status-filter" name="status"><option value="">Semua status</option><?php foreach(['Pending','Paid','Expired','Cancelled'] as $option): ?><option value="<?= $option ?>" <?= $status===$option?'selected':'' ?>><?= $option ?></option><?php endforeach ?></select></div>
                <button class="btn btn-outline-pink" type="submit"><i class="bi bi-funnel me-1"></i>Terapkan Filter</button>
            </form>
            <div class="table-responsive"><table class="table align-middle">
                <thead><tr><th>Booking / Tanggal</th><th>Customer</th><th>Acara</th><th>Status</th><th>Metode</th><th>Total</th></tr></thead>
                <tbody><?php foreach($rows as $row): ?><tr>
                    <td><strong><?= esc($row['code']) ?></strong><div class="small text-muted"><time data-local-datetime datetime="<?= esc(gmdate('Y-m-d\TH:i:s\Z', strtotime($row['created_at'].' UTC'))) ?>"><?= esc($row['created_at']) ?></time></div></td>
                    <td><?= esc($row['customer_name']) ?><div class="small text-muted"><?= esc($row['email']) ?></div></td>
                    <td><?= esc($row['event_title']) ?></td>
                    <td><span class="status <?= strtolower($row['status']) ?>"><?= esc($row['status']) ?></span></td>
                    <td><?= esc($row['payment_name'] ?: '—') ?></td>
                    <td class="text-nowrap">Rp <?= number_format($row['total'],0,",",".") ?></td>
                </tr><?php endforeach ?><?php if(!$rows): ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi untuk filter ini.</td></tr><?php endif ?></tbody>
            </table></div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
