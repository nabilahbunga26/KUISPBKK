<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<section class="checkout-page" data-booking-status="<?= esc($booking['status']) ?>">
    <div class="container">
        <div class="checkout-header"><a href="<?= site_url('/customer/dashboard') ?>"><i class="bi bi-arrow-left"></i>Kembali</a><div class="checkout-stepper"><span class="done">1</span><small>Pilihan</small><i></i><span class="active">2</span><small>Pembayaran</small><i></i><span>3</span><small>Konfirmasi</small></div></div>
        <div class="checkout-grid">
            <main class="payment-main">
                <div class="checkout-panel"><div class="checkout-panel-head"><div><p class="eyebrow mb-1">Selesaikan pembayaran</p><h2>Pilih Metode Pembayaran</h2></div><div class="payment-expiry countdown-expiry"><i class="bi bi-clock"></i><div><small>Batas pembayaran</small><strong id="paymentCountdown" data-expires="<?= esc(date('c',strtotime($booking['expires_at']))) ?>">15:00</strong></div></div></div>
                    <div class="payment-tabs" role="tablist"><button class="payment-tab active" type="button" data-payment-tab="bank"><i class="bi bi-bank"></i><span>Transfer Bank</span></button><button class="payment-tab" type="button" data-payment-tab="ewallet"><i class="bi bi-phone"></i><span>E-Wallet</span></button></div>
                    <form id="paymentForm" method="post" action="<?= site_url('/customer/payments/'.$booking['code'].'/demo') ?>">
                        <?= csrf_field() ?><input type="hidden" name="payment_type" id="paymentType" value="bank"><input type="hidden" name="payment_name" id="paymentName" value=""><input type="hidden" name="account_number" id="bankAccountNumber" value="<?= esc($virtualAccount) ?>">
                        <div class="payment-pane active" id="pane-bank"><p class="payment-pane-title">Pilih bank tujuan</p><div class="bank-grid">                        <?php foreach($banks as $bank): ?><?php $logoMap=['BCA'=>'bca','BNI'=>'bni','BRI'=>'bri','Mandiri'=>'mandiri','CIMB Niaga'=>'cimb-niaga','BTPN'=>'btpn','BTN'=>'btn','Danamon'=>'danamon','Permata'=>'permata','BSI'=>'bsi','Maybank'=>'maybank','OCBC'=>'ocbc','UOB'=>'uob','Bank Jago'=>'bank-jago','Seabank'=>'seabank']; $logo=$logoMap[$bank]??''; ?><label class="bank-option"><input type="radio" name="bank_choice" value="<?= esc($bank) ?>"><span class="bank-logo <?= $logo?'has-logo':'' ?>">                                                <?php $png=FCPATH.'assets/payment/'.$logo.'.png'; $svg=FCPATH.'assets/payment/'.$logo.'.svg'; if($logo&&is_file($png)):?><img src="<?= base_url('assets/payment/'.$logo.'.png').($logo==='seabank'?'?v=20261202':'') ?>" alt="<?= esc($bank) ?>"><?php elseif($logo&&is_file($svg)):?><img src="<?= base_url('assets/payment/'.$logo.'.svg') ?>" alt="<?= esc($bank) ?>"><?php else:?><span><?= esc(substr($bank,0,1)) ?></span><?php endif ?></span><strong><?= esc($bank) ?></strong><i class="bi bi-check-circle-fill"></i></label><?php endforeach ?></div><div class="virtual-account-box" id="virtualBox"><small>Virtual Account <?= esc($banks[0]) ?></small><div><strong id="virtualNumber"><?= esc($virtualAccount) ?></strong><button type="button" class="copy-button" data-copy="<?= esc($virtualAccount) ?>"><i class="bi bi-copy"></i>Salin</button></div><p>Nomor ini dibuat khusus untuk demo booking ini dan tidak menerima dana nyata.</p></div></div>
                        <div class="payment-pane" id="pane-ewallet"><p class="payment-pane-title">Pilih e-wallet</p><div class="ewallet-grid">                        <?php foreach($ewallets as $wallet): ?><?php $logoMap=['GoPay'=>'gopay','OVO'=>'ovo','Dana'=>'dana','ShopeePay'=>'shopeepay','LinkAja'=>'linkaja','Isaku'=>'isaku','QRIS'=>'qris']; $logo=$logoMap[$wallet]??''; ?><label class="ewallet-option"><input type="radio" name="ewallet_choice" value="<?= esc($wallet) ?>"><span class="ewallet-logo <?= $logo?'has-logo':'' ?>">                        <?php $png=FCPATH.'assets/payment/'.$logo.'.png'; $svg=FCPATH.'assets/payment/'.$logo.'.svg'; if($logo&&is_file($png)):?><img src="<?= base_url('assets/payment/'.$logo.'.png') ?>" alt="<?= esc($wallet) ?>"><?php elseif($logo&&is_file($svg)):?><img src="<?= base_url('assets/payment/'.$logo.'.svg') ?>" alt="<?= esc($wallet) ?>"><?php else:?><span><?= esc(substr($wallet,0,1)) ?></span><?php endif ?></span><strong><?= esc($wallet) ?></strong><i class="bi bi-check-circle-fill"></i></label><?php endforeach ?></div><div class="ewallet-number-box" id="ewalletNumberBox"><label class="form-label">Nomor e-wallet</label><div class="phone-input"><span>+62</span><input class="form-control" type="tel" name="account_number" id="ewalletNumber" placeholder="81234567890" inputmode="numeric"></div><small>Gunakan nomor yang terdaftar pada aplikasi e-wallet pilihan.</small></div><div class="qris-payment-box" id="qrisBox" style="display:none"><div class="qris-preview"><div class="qris-logo"><img src="<?= base_url('assets/payment/qris.png') ?>" alt="QRIS"></div><div id="qrisQrImage" class="qris-qr"></div></div><strong>QRIS - Scan untuk membayar</strong><small>Gunakan aplikasi mobile banking atau e-wallet yang mendukung QRIS.</small></div></div>
                        <div class="demo-payment-warning"><i class="bi bi-info-circle"></i><div><strong>Mode pembayaran demo</strong><span>Aplikasi tidak memindahkan dana atau terhubung ke bank/provider. Pembayaran ini hanya mensimulasikan status berhasil.</span></div></div>
                        <button class="btn btn-pink checkout-pay-button" id="confirmPayment" type="submit"><i class="bi bi-shield-check"></i>Konfirmasi Pembayaran Demo</button>
                    </form>
                </div>
            </main>
            <aside class="checkout-summary">
                <div class="summary-event"><img src="<?= esc($event['poster'] ?? '') ?>" alt="<?= esc($event['title'] ?? 'Event') ?>"><div><span><?= date('d M Y',strtotime($event['starts_at'] ?? date('Y-m-d'))) ?></span><h4><?= esc($event['title'] ?? 'Acara TIKETIN') ?></h4><small><i class="bi bi-geo-alt"></i><?= esc($event['venue'] ?? '-') ?></small></div></div>
                <div class="summary-card"><p class="summary-title">Ringkasan Pesanan</p><div class="summary-row"><span>Nama customer</span><strong><?= esc($customer['name'] ?? '') ?></strong></div><div class="summary-row"><span>Booking</span><strong><?= esc($booking['code']) ?></strong></div><div class="summary-row"><span>Subtotal</span><strong>Rp <?= number_format($booking['subtotal'],0,",",".") ?></strong></div><div class="summary-row"><span>Biaya layanan</span><strong>Rp <?= number_format($booking['fee'],0,",",".") ?></strong></div><div class="summary-row"><span>Pajak</span><strong>Rp <?= number_format($booking['tax'],0,",",".") ?></strong></div><div class="summary-row"><span>Diskon</span><strong>- Rp <?= number_format($booking['discount'],0,",",".") ?></strong></div><div class="summary-total"><span>Total pembayaran</span><strong>Rp <?= number_format($booking['total'],0,",",".") ?></strong></div></div>
            </aside>
        </div>
    </div>
</section>
<script>
const countdown=document.getElementById('paymentCountdown');
if(countdown){
 const expires=new Date(countdown.dataset.expires).getTime();
 const tick=()=>{
  const remaining=Math.max(0,Math.floor((expires-Date.now())/1000));
  const minutes=Math.floor(remaining/60),seconds=remaining%60;
  countdown.textContent=String(minutes).padStart(2,'0')+':'+String(seconds).padStart(2,'0');
  countdown.classList.toggle('danger',remaining<=60);
  if(remaining===0){
   const button=document.getElementById('confirmPayment');
   if(button){button.disabled=true;button.innerHTML='<i class="bi bi-clock"></i>Waktu pembayaran habis';}
   document.querySelectorAll('.payment-tab,.bank-option input,.ewallet-option input').forEach(el=>el.disabled=true);
  }else setTimeout(tick,1000);
 };
 tick();
}
const tabs=document.querySelectorAll('.payment-tab'), panes=document.querySelectorAll('.payment-pane'), paymentType=document.getElementById('paymentType'), paymentName=document.getElementById('paymentName');
tabs.forEach(tab=>tab.addEventListener('click',()=>{
 tabs.forEach(t=>t.classList.remove('active')); tab.classList.add('active');
 panes.forEach(p=>p.classList.remove('active')); document.getElementById('pane-'+tab.dataset.paymentTab).classList.add('active');
 paymentType.value=tab.dataset.paymentTab; paymentName.value='';
 document.getElementById('bankAccountNumber').disabled=tab.dataset.paymentTab!=='bank';
 document.getElementById('ewalletNumber').disabled=tab.dataset.paymentTab==='bank';
}));
document.querySelectorAll('input[name=bank_choice]').forEach(input=>input.addEventListener('change',()=>{
 paymentName.value=input.value;
 document.querySelector('#virtualBox small').textContent='Virtual Account '+input.value;
 const prefixes={BCA:'390',BNI:'988',BRI:'002',Mandiri:'888','CIMB Niaga':'800',BTPN:'903',BTN:'002',Danamon:'800',Permata:'821',BSI:'451',Maybank:'512',OCBC:'817',UOB:'107','Bank Jago':'333',Seabank:'886'};
 const source='<?= (int)$booking['customer_id'] ?>|<?= esc($booking['code']) ?>|'+input.value;
 let hash=0;
 for(let i=0;i<source.length;i++) hash=(hash*31+source.charCodeAt(i))>>>0;
 let digits=String(hash).padStart(12,'0').slice(-12);
 const account=(prefixes[input.value]||'880')+digits;
 document.getElementById('virtualNumber').textContent=account;
 document.querySelector('.copy-button').dataset.copy=account;
 document.getElementById('bankAccountNumber').value=account;
}));
document.querySelectorAll('input[name=ewallet_choice]').forEach(input=>input.addEventListener('change',()=>{
 paymentName.value=input.value;
 const isQris=input.value==='QRIS';
 document.getElementById('ewalletNumberBox').style.display=isQris?'none':'block';
 document.getElementById('qrisBox').style.display=isQris?'block':'none';
 document.getElementById('qrisQrImage').innerHTML='<img src="<?= site_url('/customer/payments/'.$booking['code'].'/qris') ?>" alt="QRIS <?= esc($booking['code']) ?>" style="width:100%;height:100%;object-fit:contain">';
}));
document.querySelectorAll('.copy-button').forEach(button=>button.addEventListener('click',async()=>{
 await navigator.clipboard?.writeText(button.dataset.copy);
 button.innerHTML='<i class="bi bi-check2"></i>Tersalin';
 setTimeout(()=>button.innerHTML='<i class="bi bi-copy"></i>Salin',1500);
}));
document.getElementById('paymentForm').addEventListener('submit',e=>{
 if(!paymentName.value){e.preventDefault();alert('Pilih bank atau e-wallet terlebih dahulu.');return;}
 if(paymentType.value==='ewallet' && paymentName.value!=='QRIS'){
  let number=document.getElementById('ewalletNumber').value.replace(/\D/g,'');
  if(number.startsWith('62')) number='0'+number.slice(2);
  if(!number.startsWith('0')) number='0'+number;
  if(!/^08[0-9]{8,12}$/.test(number)){alert('Masukkan nomor e-wallet yang valid.');e.preventDefault();return;}
  document.getElementById('ewalletNumber').value=number;
 }else if(paymentType.value==='ewallet' && paymentName.value==='QRIS'){
  document.getElementById('ewalletNumber').disabled=true;
 }
 const button=document.getElementById('confirmPayment');
 if(button.disabled){e.preventDefault();return;}
 button.disabled=true;
 button.innerHTML='<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
});
</script>
<?= $this->endSection() ?>
