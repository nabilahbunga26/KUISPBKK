<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<section class="section-pad">
    <div class="container" style="max-width:1000px">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3"><div><p class="eyebrow mb-1">Check-in</p><h2>Validasi Tiket</h2></div><div class="d-flex gap-2"><a class="btn btn-outline-pink" href="<?= site_url('/officer/dashboard') ?>"><i class="bi bi-grid me-1"></i>Dashboard</a><a class="btn btn-pink" href="<?= site_url('/officer/reports/check-ins/export') ?>"><i class="bi bi-file-earmark-spreadsheet me-1"></i>Excel Check-in</a></div></div>
        <?php if($msg=session()->getFlashdata('checkin')): ?>
            <div class="alert <?= str_starts_with($msg,'Valid')?'alert-success':(str_starts_with($msg,'Tiket sudah')?'alert-warning':'alert-danger') ?> mt-3">
                <strong><?= esc($msg) ?></strong>
            </div>
        <?php endif ?>
        <div class="row g-4 mt-1">
            <div class="col-lg-7">
                <div class="detail-card h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Pemindai Kamera</h5>
                        <button type="button" class="btn btn-sm btn-outline-pink" id="startCamera"><i class="bi bi-camera me-1"></i>Buka Kamera</button>
                    </div>
                    <div class="scan-area" id="scanArea">
                        <video id="cameraVideo" autoplay playsinline></video>
                        <div class="scan-empty" id="scanEmpty"><i class="bi bi-qr-code-scan"></i><strong class="d-block mt-2">Kamera belum aktif</strong><small class="text-muted">Gunakan HTTPS atau localhost untuk akses kamera.</small></div>
                        <div class="scan-frame"></div>
                    </div>
                    <small class="text-muted d-block mt-2">Deteksi QR otomatis memerlukan browser yang mendukung BarcodeDetector. Lookup kode manual tetap tersedia.</small>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="detail-card h-100">
                    <h5>Pencarian Manual</h5>
                    <p class="text-muted small">Gunakan bila kamera tidak tersedia.</p>
                    <form method="post" action="<?= site_url('/officer/validate') ?>">
                        <?= csrf_field() ?>
                        <label class="form-label">Pilih Acara</label>
                        <select class="form-select mb-3" name="event_id" required <?= !$events?'disabled':'' ?>>
                            <?php foreach($events as $e): ?>
                                <option value="<?= $e['id'] ?>"><?= esc($e['title']) ?></option>
                            <?php endforeach ?>
                        </select>
                        <label class="form-label">Kode Tiket</label>
                        <input class="form-control" name="ticket_code" placeholder="Contoh: ET-083AAADF26" required>
                        <button class="btn btn-pink w-100 mt-3" <?= !$events?'disabled':'' ?>><i class="bi bi-search me-1"></i>Validasi Tiket</button>
                        <?php if(!$events): ?><div class="alert alert-warning mt-3 mb-0">Akun Anda belum ditugaskan ke acara. Hubungi admin untuk mendapatkan akses check-in.</div><?php endif ?>
                    </form>
                    <?php if($data=session()->getFlashdata('checkin_data')): ?>
                        <div class="scan-result-card mt-3">
                            <div class="scan-result-success"><i class="bi bi-check-circle-fill"></i><div><strong>Check-in diterima</strong><small><?= esc($data['checked_at']) ?> WIB</small></div></div>
                            <div class="scan-participant"><span>Peserta</span><strong><?= esc($data['attendee_name']) ?></strong><small><?= esc($data['attendee_email']) ?></small></div>
                            <div class="scan-info-grid">
                                <div><span>Acara</span><strong><?= esc($data['event']) ?></strong></div>
                                <div><span>Kategori</span><strong><?= esc($data['category']) ?></strong></div>
                                <div><span>Kode Tiket</span><strong><?= esc($data['ticket_code']) ?></strong></div>
                                <div><span>Booking</span><strong><?= esc($data['booking']) ?></strong></div>
                                <div><span>Lokasi</span><strong><?= esc($data['venue']) ?></strong></div>
                                <div><span>Status</span><strong class="text-success"><?= esc($data['status']) ?></strong></div>
                            </div>
                        </div>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
document.getElementById('startCamera')?.addEventListener('click', async () => {
 const video=document.getElementById('cameraVideo'), empty=document.getElementById('scanEmpty');
 try {
  const stream=await navigator.mediaDevices.getUserMedia({video:{facingMode:'environment'}});
  video.srcObject=stream; empty.style.display='none';
  if('BarcodeDetector' in window){
   const detector=new BarcodeDetector({formats:['qr_code']}); let scanning=true;
   const scan=async()=>{if(!scanning)return;try{const codes=await detector.detect(video);if(codes.length){scanning=false;let value=codes[0].rawValue||'';let code=value;try{const url=new URL(value);code=url.pathname.split('/').filter(Boolean).pop()||value}catch(e){}code=code.replace(/\/qr$/,'');const input=document.querySelector('input[name=ticket_code]');if(input){input.value=code;input.closest('form').requestSubmit()}}}catch(e){}if(scanning)requestAnimationFrame(scan)};scan();
  }else{empty.innerHTML='<i class="bi bi-qr-code-scan"></i><strong class="d-block mt-2">Pratinjau kamera aktif</strong><small>Browser ini belum mendukung deteksi QR. Gunakan kode manual.</small>'}
 }catch(e){empty.innerHTML='<i class="bi bi-camera-video-off"></i><strong class="d-block mt-2">Kamera tidak tersedia</strong><small>Kode manual tetap dapat digunakan.</small>'}
});
</script>
<?= $this->endSection() ?>
