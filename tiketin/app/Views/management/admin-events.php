<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<section class="section-pad">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div><p class="eyebrow mb-1">Kontrol platform</p><h2>Moderasi Acara</h2><p class="text-muted mb-0">Periksa penyelenggara dan kategori tiket sebelum acara dipublikasikan.</p></div>
            <form method="get" class="d-flex gap-2"><input class="form-control" name="q" value="<?= esc($search) ?>" placeholder="Acara, kategori, organizer"><button class="btn btn-pink"><i class="bi bi-search me-1"></i>Cari</button><?php if($search!==''): ?><a class="btn btn-light" href="<?= site_url('/admin/events') ?>">Reset</a><?php endif ?></form>
        </div>
        <div class="detail-card"><div class="table-responsive"><table class="table align-middle">
            <thead><tr><th>Acara</th><th>Penyelenggara</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th>Moderasi</th></tr></thead>
            <tbody><?php foreach($events as $event): $nextStatus=$event['status']==='Published'?'Draft':'Published'; ?>
                <tr><td><strong><?= esc($event['title']) ?></strong><div class="small text-muted"><?= esc($event['venue']) ?></div></td>
                    <td><?= esc($event['organizer_name']) ?></td><td><?= esc($event['category_name']) ?></td>
                    <td><?= date('d M Y, H:i',strtotime($event['starts_at'])) ?></td>
                    <td><span class="status <?= strtolower(str_replace(' ','-',$event['status'])) ?>"><?= esc($event['status']) ?></span></td>
                    <td><form method="post" action="<?= site_url('/admin/events/'.$event['id'].'/status') ?>"><?= csrf_field() ?>
                        <input type="hidden" name="status" value="<?= esc($nextStatus) ?>">
                        <button class="btn btn-sm <?= $nextStatus==='Published'?'btn-pink':'btn-outline-secondary' ?>" type="submit"><i class="bi <?= $nextStatus==='Published'?'bi-globe2':'bi-file-earmark' ?> me-1"></i><?= $nextStatus==='Published'?'Publikasikan':'Kembalikan ke Draft' ?></button>
                    </form></td></tr>
            <?php endforeach ?><?php if(!$events): ?><tr><td colspan="6" class="text-center text-muted py-4">Tidak ada acara yang cocok.</td></tr><?php endif ?></tbody>
        </table></div></div>
    </div>
</section>
<?= $this->endSection() ?>
