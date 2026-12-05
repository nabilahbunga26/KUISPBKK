const EVENTS = [
  { id:1, slug:"pink-pop-festival", title:"Pink Pop Festival 2026", category:"Festival", date:"18", month:"DES", fullDate:"18 Desember 2026", time:"18:00 - 23:00 WIB", venue:"Jakarta Convention Hall", address:"Jl. Gatot Subroto, Jakarta Selatan", poster:"https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=900&q=85", price:250000, sold:82, organizer:"Ceria Live Indonesia", description:"Festival musik penuh warna dengan sederet musisi terbaik Indonesia. Nikmati malam penuh energi, food festival, dan pengalaman kreatif yang tak terlupakan." },
  { id:2, slug:"creative-conference", title:"Creative Business Conference", category:"Seminar", date:"21", month:"DES", fullDate:"21 Desember 2026", time:"09:00 - 16:00 WIB", venue:"Artotel Suites", address:"Jl. Sunda No. 3, Bandung", poster:"https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=900&q=85", price:180000, sold:65, organizer:"Creative Hub", description:"Satu hari belajar bersama praktisi kreatif, founder, desainer, dan pemasar untuk membangun bisnis yang relevan." },
  { id:3, slug:"dreamy-night-concert", title:"Dreamy Night Concert", category:"Konser", date:"27", month:"DES", fullDate:"27 Desember 2026", time:"19:30 - 22:30 WIB", venue:"ICE BSD Hall 2", address:"BSD City, Tangerang", poster:"https://images.unsplash.com/photo-1524368535928-5b5e00ddc76b?auto=format&fit=crop&w=900&q=85", price:350000, sold:74, organizer:"Nusa Entertainment", description:"Konser intim bertema romantis yang dibawakan musisi-favorit dalam produksi cahaya dan visual spektakuler." },
  { id:4, slug:"seni-kota-expo", title:"Seni Kota Expo & Workshop", category:"Pameran", date:"10", month:"JAN", fullDate:"10 Januari 2027", time:"10:00 - 20:00 WIB", venue:"Grand Gallery Surabaya", address:"Jl. Tunjungan No. 12, Surabaya", poster:"https://images.unsplash.com/photo-1549490349-8643362247b5?auto=format&fit=crop&w=900&q=85", price:75000, sold:48, organizer:"Ruang Seni Nusantara", description:"Pameran seni rupa kontemporer, instalasi interaktif, market karya lokal, dan workshop mingguan untuk semua usia." },
  { id:5, slug:"tech-women-summit", title:"Tech Women Summit 2027", category:"Workshop", date:"14", month:"JAN", fullDate:"14 Januari 2027", time:"08:30 - 17:00 WIB", venue:"The Ritz Ballroom", address:"Jl. HR Rasuna Said, Jakarta", poster:"https://images.unsplash.com/photo-1591115765373-5207764f72e7?auto=format&fit=crop&w=900&q=85", price:220000, sold:58, organizer:"SheTech Indonesia", description:"Summit tahunan untuk bertukar pengalaman, menemukan mentor, dan membangun karier di industri teknologi." },
  { id:6, slug:"community-walk", title:"Community Walk & Fun Fest", category:"Komunitas", date:"23", month:"JAN", fullDate:"23 Januari 2027", time:"06:00 - 12:00 WIB", venue:"Taman Suropati", address:"Menteng, Jakarta Pusat", poster:"https://images.unsplash.com/photo-1517457373958-b7bdd4587205?auto=format&fit=crop&w=900&q=85", price:45000, sold:36, organizer:"Good Circle Community", description:"Gerak sehat, berbagi cerita, dan sesi komunitas yang hangat untuk memulai akhir pekan dengan positif." }
];

const CATEGORIES = [
  ["Semua","grid"],["Konser","music-note-beamed"],["Festival","stars"],["Seminar","mic"],["Pameran","palette"],["Workshop","tools"],["Komunitas","people"]
];

const state = {
  user: JSON.parse(localStorage.getItem("ticketin_user") || "null"),
  bookings: JSON.parse(localStorage.getItem("ticketin_bookings") || "[]")
};

const app = document.getElementById("app");
const rupiah = n => new Intl.NumberFormat("id-ID",{style:"currency",currency:"IDR",maximumFractionDigits:0}).format(n);

function escapeHtml(value) {
  return String(value).replace(/[&<>"']/g, c => ({ "&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#039;" }[c]));
}

function eventCard(e) {
  return `<article class="event-card" data-event="${e.slug}">
    <div class="event-cover">
      <img src="${e.poster}" alt="${escapeHtml(e.title)}">
      <div class="event-date"><strong>${e.date}</strong><span>${e.month}</span></div>
    </div>
    <div class="event-body">
      <span class="event-category">${e.category}</span>
      <h3>${e.title}</h3>
      <div class="event-meta"><i class="bi bi-calendar3"></i>${e.fullDate}</div>
      <div class="event-meta"><i class="bi bi-geo-alt"></i>${e.venue}</div>
      <div class="event-footer"><span>Mulai dari</span><strong>${rupiah(e.price)}</strong></div>
    </div>
  </article>`;
}

function footer() {
  return `<footer class="footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-5"><a class="brand" href="#" data-route="home"><span class="brand-mark"><i class="bi bi-ticket-perforated-fill"></i></span><span>TIKETIN</span></a><p class="mt-3 pe-lg-5">Platform sederhana untuk menemukan dan menikmati acara favoritmu, dari konser hingga workshop.</p></div>
        <div class="col-6 col-lg-2"><h6>Eksplorasi</h6><div class="footer-links"><a href="#" data-route="events">Cari Acara</a><a href="#">Kategori</a><a href="#">Acara Terbaru</a></div></div>
        <div class="col-6 col-lg-2"><h6>TIKETIN</h6><div class="footer-links"><a href="#" data-route="about">Tentang Kami</a><a href="#">Bantuan</a><a href="#">Syarat</a></div></div>
        <div class="col-lg-3"><h6>Ikuti Kami</h6><div class="d-flex gap-2"><button class="icon-btn"><i class="bi bi-instagram"></i></button><button class="icon-btn"><i class="bi bi-twitter-x"></i></button><button class="icon-btn"><i class="bi bi-tiktok"></i></button></div></div>
      </div>
      <div class="footer-bottom d-flex justify-content-between"><span>&copy; 2026 TIKETIN</span><span>Made for great experiences</span></div>
    </div>
  </footer>`;
}

function homePage() {
  app.innerHTML = `<section class="hero">
    <div class="container hero-inner">
      <div class="hero-copy">
        <p class="eyebrow">Temukan pengalaman baru</p>
        <h1>Acara seru,<br><span>tinggal pilih.</span></h1>
        <p>Dapatkan tiket acara favoritmu dengan mudah, aman, dan praktis. Semua ada di satu tempat.</p>
        <div class="search-panel">
          <div class="search-field"><i class="bi bi-search"></i><input id="heroSearch" placeholder="Cari nama acara"></div>
          <div class="search-field"><i class="bi bi-geo-alt"></i><select id="heroLocation"><option value="">Semua kota</option><option>Jakarta</option><option>Bandung</option><option>Surabaya</option><option>Tangerang</option></select></div>
          <button class="btn btn-pink h-100 px-4" id="heroSearchBtn">Cari</button>
        </div>
      </div>
      <div class="hero-art">
        <div class="poster-stack">
          <div class="mini-poster poster-a"><img src="${EVENTS[0].poster}" alt=""></div>
          <div class="mini-poster poster-b"><img src="${EVENTS[2].poster}" alt=""></div>
          <div class="floating-badge one"><i class="bi bi-check-circle-fill"></i>Tiket terverifikasi</div>
          <div class="floating-badge two"><i class="bi bi-ticket-perforated-fill"></i>Pemesanan mudah</div>
        </div>
      </div>
    </div>
  </section>
  <section class="section-pad pb-4">
    <div class="container">
      <div class="section-head"><div><p class="eyebrow mb-1">Jelajahi</p><h2>Kategori Populer</h2></div></div>
      <div class="category-row" id="categoryRow">
        ${CATEGORIES.slice(1).map((c,i)=>`<div class="category-card" data-category="${c[0]}"><div class="category-icon"><i class="bi bi-${c[1]}"></i></div><strong>${c[0]}</strong><small>${[12,8,5,9,7,14][i]} Acara</small></div>`).join("")}
      </div>
    </div>
  </section>
  <section class="section-pad">
    <div class="container">
      <div class="section-head"><div><p class="eyebrow mb-1">Paling diminati</p><h2>Acara Populer</h2></div><a href="#" class="text-link" data-route="events">Lihat semua <i class="bi bi-arrow-right"></i></a></div>
      <div class="event-grid">${EVENTS.slice(0,4).map(eventCard).join("")}</div>
    </div>
  </section>
  <section class="container mb-5"><div class="promo-band"><div class="promo-content"><p class="eyebrow text-white mb-1">Untuk penyelenggara</p><h2>Kelola acara lebih mudah.</h2><p class="mb-3">Jual tiket, pantau peserta, dan cek-in QR dalam satu dashboard.</p><button class="btn btn-light rounded-3 fw-bold" data-route="login">Masuk Dashboard</button></div></div></section>
  ${footer()}`;
  bindEventClicks();
  document.getElementById("heroSearchBtn").addEventListener("click",()=>{sessionStorage.setItem("ticketin_search",document.getElementById("heroSearch").value);eventsPage();});
  document.querySelectorAll(".category-card").forEach(el=>el.addEventListener("click",()=>{sessionStorage.setItem("ticketin_category",el.dataset.category);eventsPage();}));
}

function eventsPage() {
  app.innerHTML = `<section class="section-pad pt-4">
    <div class="container">
      <div class="d-flex justify-content-between align-items-end mb-4"><div><p class="eyebrow mb-1">Temukan pengalamanmu</p><h1 class="mb-0" style="letter-spacing:-1.5px">Semua Acara</h1></div></div>
      <div class="filter-bar">
        <input class="form-control" id="eventSearch" placeholder="Cari acara..." value="${escapeHtml(sessionStorage.getItem("ticketin_search")||"")}">
        <select class="form-select" id="eventCategory"><option value="">Semua kategori</option>${CATEGORIES.slice(1).map(c=>`<option ${sessionStorage.getItem("ticketin_category")===c[0]?"selected":""}>${c[0]}</option>`).join("")}</select>
        <select class="form-select" id="eventLocation"><option value="">Semua lokasi</option><option>Jakarta</option><option>Bandung</option><option>Surabaya</option><option>Tangerang</option></select>
        <button class="btn btn-pink" id="filterBtn"><i class="bi bi-funnel me-1"></i>Filter</button>
      </div>
      <div class="event-grid" id="eventResults">${EVENTS.map(eventCard).join("")}</div>
    </div>
  </section>${footer()}`;
  bindEventClicks();
  document.getElementById("filterBtn").addEventListener("click",filterEvents);
  [document.getElementById("eventSearch"),document.getElementById("eventCategory")].forEach(el=>el.addEventListener("change",filterEvents));
  document.getElementById("eventLocation").addEventListener("change",filterEvents);
  if(sessionStorage.getItem("ticketin_search")||sessionStorage.getItem("ticketin_category")) filterEvents();
  sessionStorage.removeItem("ticketin_search");sessionStorage.removeItem("ticketin_category");
}

function filterEvents() {
  const q=document.getElementById("eventSearch").value.toLowerCase();
  const cat=document.getElementById("eventCategory").value;
  const loc=document.getElementById("eventLocation").value;
  const found=EVENTS.filter(e=>(!q||e.title.toLowerCase().includes(q))&&(!cat||e.category===cat)&&(!loc||e.address.includes(loc)||e.venue.includes(loc)));
  document.getElementById("eventResults").innerHTML=found.length?found.map(eventCard).join(""):`<div class="empty-state col-12"><i class="bi bi-calendar2-x d-block mb-2"></i><h5>Acara tidak ditemukan</h5><p>Coba kata kunci atau filter lainnya.</p></div>`;
  bindEventClicks();
}

function detailPage(slug) {
  const e=EVENTS.find(x=>x.slug===slug)||EVENTS[0];
  app.innerHTML=`<section class="section-pad pt-4">
    <div class="container">
      <nav class="mb-3"><a href="#" data-route="events" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali ke semua acara</a></nav>
      <div class="detail-hero"><img src="${e.poster}" alt="${escapeHtml(e.title)}"><div class="detail-title"><span class="badge bg-white text-dark mb-2">${e.category}</span><h1>${e.title}</h1><span><i class="bi bi-geo-alt me-1"></i>${e.venue}</span></div></div>
      <div class="detail-layout">
        <div>
          <div class="detail-card"><p class="eyebrow mb-2">Tentang acara</p><h3>Deskripsi Acara</h3><p class="text-muted">${e.description}</p><hr><div class="row g-3"><div class="col-sm-6"><div class="event-meta"><i class="bi bi-calendar-check"></i><span><strong>Tanggal</strong><br>${e.fullDate}</span></div></div><div class="col-sm-6"><div class="event-meta"><i class="bi bi-clock"></i><span><strong>Waktu</strong><br>${e.time}</span></div></div><div class="col-sm-6"><div class="event-meta"><i class="bi bi-pin-map"></i><span><strong>Lokasi</strong><br>${e.venue}</span></div></div><div class="col-sm-6"><div class="event-meta"><i class="bi bi-person-badge"></i><span><strong>Diselenggarakan oleh</strong><br>${e.organizer}</span></div></div></div></div>
        </div>
        <aside>
          <div class="detail-card position-sticky" style="top:100px">
            <p class="eyebrow mb-2">Pilih tiket</p>
            <div class="ticket-option selected" data-tier="Regular" data-price="${e.price}"><div><h6>Regular</h6><small>Sisa 100 tiket</small></div><strong>${rupiah(e.price)}</strong></div>
            ${e.category==="Konser"||e.category==="Festival"?`<div class="ticket-option" data-tier="VIP" data-price="${e.price+350000}"><div><h6>VIP</h6><small>Area depan & akses lounge</small></div><strong>${rupiah(e.price+350000)}</strong></div>`:""}
            <button class="btn btn-pink w-100 mt-2" id="bookNow">Pesan Sekarang</button>
          </div>
        </aside>
      </div>
    </div>
  </section>${footer()}`;
  let tier="Regular",price=e.price;
  document.querySelectorAll(".ticket-option").forEach(el=>el.addEventListener("click",()=>{document.querySelectorAll(".ticket-option").forEach(x=>x.classList.remove("selected"));el.classList.add("selected");tier=el.dataset.tier;price=Number(el.dataset.price);}));
  document.getElementById("bookNow").addEventListener("click",()=>openBooking(e,tier,price));
}

function openBooking(e,tier,price) {
  if(!state.user){sessionStorage.setItem("ticketin_redirect","booking:"+e.slug+":"+tier+":"+price);showLogin("Silakan masuk terlebih dahulu untuk memesan.");return;}
  const modal=new bootstrap.Modal(document.getElementById("bookingModal"));
  let quantity=1;
  const render=()=>document.getElementById("bookingBody").innerHTML=`<div class="booking-steps"><div class="booking-step active"></div><div class="booking-step"></div><div class="booking-step"></div></div>
    <div class="row g-4"><div class="col-md-7">
      <h6 class="mb-3">Data Peserta</h6><div id="attendeeFields">${[1].map((_,i)=>`<div class="attendee-row"><input class="form-control attendee-name" placeholder="Nama peserta ${i+1}" value="${i===0?escapeHtml(state.user.name):""}"><input class="form-control attendee-email" type="email" placeholder="Email peserta" value="${i===0?escapeHtml(state.user.email):""}"></div>`).join("")}</div>
      <label class="form-label mt-2">Jumlah Tiket</label><select class="form-select" id="quantity">${[1,2,3,4,5].map(n=>`<option ${n===quantity?"selected":""}>${n}</option>`).join("")}</select>
    </div><div class="col-md-5"><div class="booking-summary"><p class="eyebrow mb-2">Ringkasan Pesanan</p><strong>${e.title}</strong><div class="text-muted small mt-1">${e.fullDate} &middot; ${tier}</div><hr><div class="booking-summary-row"><span>${quantity} x ${rupiah(price)}</span><span>${rupiah(quantity*price)}</span></div><div class="booking-summary-row"><span>Biaya layanan</span><span>Rp5.000</span></div><div class="booking-summary-row total"><span>Total</span><span>${rupiah(quantity*price+5000)}</span></div></div><div class="alert alert-light border mt-3 mb-0 small"><i class="bi bi-clock me-1 text-danger"></i>Batas pembayaran <strong>15 menit</strong></div></div></div>
    <button class="btn btn-pink w-100 mt-4" id="continuePayment">Lanjut ke Pembayaran</button>`;
  render();
  document.getElementById("bookingBody").addEventListener("change",qtyHandler);
  function qtyHandler(ev){if(ev.target.id==="quantity"){quantity=Number(ev.target.value);render();document.getElementById("bookingBody").addEventListener("change",qtyHandler);}}
  modal.show();
  setTimeout(()=>document.getElementById("continuePayment").addEventListener("click",()=>paymentStep(e,tier,price,quantity)),100);
}

function paymentStep(e,tier,price,quantity) {
  const total=quantity*price+5000;
  document.getElementById("bookingBody").innerHTML=`<div class="booking-steps"><div class="booking-step active"></div><div class="booking-step active"></div><div class="booking-step"></div></div>
    <div class="row g-4"><div class="col-md-7"><h6>Pilih Metode Pembayaran</h6>
      <label class="ticket-option"><input class="form-check-input me-2" type="radio" name="pay" checked><div><strong class="text-dark d-block">Demo QRIS</strong><small>Pembayaran demonstrasi lokal</small></div></label>
      <label class="ticket-option"><input class="form-check-input me-2" type="radio" name="pay"><div><strong class="text-dark d-block">Virtual Account Demo</strong><small>Bank simulasi, bukan transaksi nyata</small></div></label>
      <div class="alert alert-warning small mt-3"><i class="bi bi-info-circle me-1"></i><strong>Mode Demo.</strong> Tidak ada dana nyata yang dipindahkan.</div>
    </div><div class="col-md-5"><div class="booking-summary"><strong>${e.title}</strong><div class="booking-summary-row total"><span>Total Demo</span><span>${rupiah(total)}</span></div></div></div></div>
    <div class="d-flex gap-2 mt-4"><button class="btn btn-outline-pink" id="backBooking">Kembali</button><button class="btn btn-pink flex-fill" id="payNow"><i class="bi bi-shield-check me-1"></i>Bayar Demo</button></div>`;
  document.getElementById("backBooking").addEventListener("click",()=>openBooking(e,tier,price));
  document.getElementById("payNow").addEventListener("click",()=>completePayment(e,tier,price,quantity,total));
}

function completePayment(e,tier,price,quantity,total) {
  const names=[...document.querySelectorAll(".attendee-name")].map(x=>x.value).filter(Boolean);
  const code="TKT-"+Math.random().toString(36).slice(2,8).toUpperCase();
  const tickets=Array.from({length:quantity},(_,i)=>({code:`${code}-${i+1}`,attendee:names[i]||state.user.name,status:"Valid"}));
  const booking={id:Date.now(),code,bookedAt:new Date().toISOString(),event:e.title,slug:e.slug,poster:e.poster,date:e.fullDate,venue:e.venue,tier,quantity,total,status:"Paid",ticketStatus:"Valid",tickets};
  state.bookings.unshift(booking);localStorage.setItem("ticketin_bookings",JSON.stringify(state.bookings));
  document.getElementById("bookingBody").innerHTML=`<div class="text-center py-4"><div class="scan-icon"><i class="bi bi-check-lg"></i></div><p class="eyebrow mb-1">Pembayaran demo berhasil</p><h4>Pemesanan Berhasil!</h4><p class="text-muted">Kode booking <strong>${code}</strong></p><button class="btn btn-pink px-4" id="viewTickets">Lihat e-Ticket</button></div>`;
  document.getElementById("viewTickets").addEventListener("click",()=>{bootstrap.Modal.getInstance(document.getElementById("bookingModal")).hide();ticketsPage();});
  toast("Pembayaran demo berhasil. e-Ticket telah diterbitkan.");
}

function loginPage() {
  app.innerHTML=`<section class="auth-page"><div class="auth-art"><div class="auth-art-card"><img src="${EVENTS[2].poster}" alt=""><div class="mt-3 d-flex justify-content-between"><strong>Dreamy Night Concert</strong><span class="text-danger fw-bold">Live</span></div></div></div><div class="auth-box"><form class="auth-form" id="loginForm"><p class="eyebrow mb-2">Selamat datang kembali</p><h2>Masuk ke TIKETIN</h2><p class="text-muted mb-4">Masuk untuk mengelola pemesanan dan tiketmu.</p><label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" autocomplete="username" required><label class="form-label">Password</label><input class="form-control" type="password" name="password" autocomplete="current-password" required><div class="d-flex justify-content-between mt-2 mb-4 small"><span></span><a href="#" class="text-decoration-none text-danger">Lupa password?</a></div><button class="btn btn-pink w-100" type="submit">Masuk</button><p class="text-center mt-3 small">Belum punya akun? <a href="#" data-route="register" class="text-danger fw-bold text-decoration-none">Daftar sekarang</a></p></form></div></section>`;
  document.getElementById("loginForm").addEventListener("submit",e=>{e.preventDefault();const email=e.target.email.value;let role="customer";if(email.includes("admin"))role="admin";else if(email.includes("organizer"))role="organizer";else if(email.includes("officer"))role="officer";login(role,email);});
}

function showLogin(message) {
  loginPage();
  toast(message);
  window.scrollTo({top:0,behavior:"smooth"});
}

function registerPage() {
  app.innerHTML=`<section class="auth-page"><div class="auth-art"><div class="auth-art-card"><img src="${EVENTS[0].poster}" alt=""><div class="mt-3 d-flex justify-content-between"><strong>Pink Pop Festival</strong><span class="text-danger fw-bold">Baru</span></div></div></div><div class="auth-box"><form class="auth-form" id="registerForm"><p class="eyebrow mb-2">Mulai pengalamanmu</p><h2>Buat Akun Baru</h2><p class="text-muted mb-4">Daftar gratis dan temukan acara favoritmu.</p><label class="form-label">Nama lengkap</label><input class="form-control mb-3" name="name" required><label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" required><label class="form-label">Password</label><input class="form-control" type="password" name="password" minlength="6" required><button class="btn btn-pink w-100 mt-4" type="submit">Daftar</button><p class="text-center mt-3 small">Sudah punya akun? <a href="#" data-route="login" class="text-danger fw-bold text-decoration-none">Masuk</a></p></form></div></section>`;
  document.getElementById("registerForm").addEventListener("submit",ev=>{ev.preventDefault();login("customer",ev.target.email.value,ev.target.name.value);toast("Akun berhasil dibuat.");});
}

function login(role,email,name) {
  state.user={name:name||({admin:"Admin TIKETIN",organizer:"Rina Organizer",officer:"Bima Petugas",customer:"Alya Putri"})[role],email,role};
  localStorage.setItem("ticketin_user",JSON.stringify(state.user));updateUserMenu();
  const redirect=sessionStorage.getItem("ticketin_redirect");
  if(redirect&&redirect.startsWith("booking:")){const [,slug,tier,price]=redirect.split(":");sessionStorage.removeItem("ticketin_redirect");detailPage(slug);setTimeout(()=>openBooking(EVENTS.find(e=>e.slug===slug),tier,Number(price)),300);return;}
  if(role==="admin")adminDashboard();else if(role==="organizer")organizerDashboard();else if(role==="officer")officerPage();else customerDashboard();
  toast("Berhasil masuk.");
}

function updateUserMenu() {
  const loginBtn=document.getElementById("loginBtn"),registerBtn=document.getElementById("registerBtn"),menu=document.getElementById("profileMenu");
  if(state.user){loginBtn.classList.add("d-none");registerBtn.classList.add("d-none");menu.classList.remove("d-none");document.getElementById("navName").textContent=state.user.name;document.getElementById("navAvatar").textContent=state.user.name[0].toUpper();
  }else{loginBtn.classList.remove("d-none");registerBtn.classList.remove("d-none");menu.classList.add("d-none");}
}

function accountShell(title,active,content) {
  const roleLabel={customer:"Customer",admin:"Super Admin",organizer:"Event Organizer",officer:"Ticket Officer"}[state.user.role];
  app.innerHTML=`<section class="account-layout"><aside class="sidebar"><div class="user-mini"><span class="avatar">${state.user.name[0]}</span><div><strong class="d-block">${escapeHtml(state.user.name)}</strong><small class="text-muted">${roleLabel}</small></div></div>
    ${state.user.role==="customer"?`<button class="side-link ${active==="dashboard"?"active":""}" data-route="customer"><i class="bi bi-grid"></i>Dashboard</button><button class="side-link ${active==="tickets"?"active":""}" data-route="tickets"><i class="bi bi-ticket-perforated"></i>Tiket Saya</button><button class="side-link ${active==="profile"?"active":""}" data-route="profile"><i class="bi bi-person"></i>Profil</button>`:
      state.user.role==="admin"?`<button class="side-link ${active==="dashboard"?"active":""}" data-route="admin"><i class="bi bi-grid"></i>Dashboard</button><button class="side-link" data-route="admin-events"><i class="bi bi-calendar-event"></i>Kelola Acara</button><button class="side-link" data-route="admin-users"><i class="bi bi-people"></i>Pengguna</button><button class="side-link" data-route="admin-reports"><i class="bi bi-bar-chart"></i>Laporan</button>`:
      state.user.role==="organizer"?`<button class="side-link ${active==="dashboard"?"active":""}" data-route="organizer"><i class="bi bi-grid"></i>Dashboard</button><button class="side-link" data-route="organizer-events"><i class="bi bi-calendar-event"></i>Acara Saya</button><button class="side-link" data-route="organizer-bookings"><i class="bi bi-receipt"></i>Pemesanan</button><button class="side-link" data-route="organizer-attendees"><i class="bi bi-people"></i>Peserta</button>`:
      `<button class="side-link" data-route="officer"><i class="bi bi-qr-code-scan"></i>Validasi Tiket</button>`}
    </aside><main class="account-main"><div class="d-flex justify-content-between align-items-center mb-4"><h3 class="mb-0">${title}</h3><span class="status paid">Demo</span></div>${content}</main></section>`;
}

function customerDashboard() {
  const paid=state.bookings.filter(b=>b.status==="Paid").length;
  accountShell("Dashboard Customer","dashboard",`<div class="stats-grid"><div class="stat-card"><i class="bi bi-ticket-perforated"></i><span>Total Pemesanan</span><strong>${state.bookings.length}</strong></div><div class="stat-card"><i class="bi bi-check2-circle"></i><span>Pembayaran Berhasil</span><strong>${paid}</strong></div><div class="stat-card"><i class="bi bi-calendar2-week"></i><span>Acara Mendatang</span><strong>${paid||1}</strong></div><div class="stat-card"><i class="bi bi-heart"></i><span>Acara Disimpan</span><strong>3</strong></div></div>
  <div class="table-card"><div class="p-3 border-bottom d-flex justify-content-between"><strong>Pemesanan Terbaru</strong><button class="text-link border-0 bg-transparent" data-route="tickets">Lihat semua</button></div>${bookingTable(state.bookings)}</div>`);
}

function bookingTable(items) {
  if(!items.length)return `<div class="empty-state"><i class="bi bi-ticket d-block mb-2"></i><h6>Belum ada pemesanan</h6><p>Temukan acara favoritmu dan pesan tiket sekarang.</p><button class="btn btn-pink" data-route="events">Cari Acara</button></div>`;
  return `<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Acara</th><th>Kode</th><th>Status</th><th>Total</th><th></th></tr></thead><tbody>${items.map(b=>`<tr><td><strong>${b.event}</strong><div class="text-muted small">${b.date}</div></td><td>${b.code}</td><td><span class="status paid">${b.status}</span></td><td>${rupiah(b.total)}</td><td><button class="btn btn-sm btn-outline-pink" data-view-ticket="${b.id}">Lihat</button></td></tr>`).join("")}</tbody></table></div>`;
}

function ticketsPage() {
  if(!state.bookings.length){accountShell("Tiket Saya","tickets",`<div class="table-card">${bookingTable([])}</div>`);return;}
  accountShell("Tiket Saya","tickets",`<div class="row g-3">${state.bookings.map(b=>`<div class="col-lg-6"><article class="ticket-pass"><div class="ticket-pass-head"><span class="small">E-TICKET &middot; ${b.tier}</span><h5 class="mb-0 mt-1">${b.event}</h5></div><div class="ticket-pass-body"><div><span class="text-muted small">Peserta</span><strong class="d-block mb-2">${b.tickets[0].attendee}</strong><span class="text-muted small">Tanggal & Lokasi</span><strong class="d-block">${b.date}</strong><small>${b.venue}</small><div class="mt-3"><span class="status valid">${b.ticketStatus}</span></div></div><div class="qr-box"><div class="qr-inner">${b.code.slice(-3)}</div></div></div></article></div>`).join("")}</div>`);
}

function profilePage(){accountShell("Profil Saya","profile",`<div class="detail-card" style="max-width:650px"><form id="profileForm"><div class="row g-3"><div class="col-md-6"><label class="form-label">Nama lengkap</label><input class="form-control" value="${escapeHtml(state.user.name)}"></div><div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" value="${escapeHtml(state.user.email)}"></div><div class="col-md-6"><label class="form-label">Nomor telepon</label><input class="form-control" value="+62 812 3456 7890"></div><div class="col-12"><label class="form-label">Alamat</label><textarea class="form-control">Jakarta, Indonesia</textarea></div></div><button type="button" class="btn btn-pink mt-3" id="saveProfile">Simpan Perubahan</button></form></div>`);setTimeout(()=>document.getElementById("saveProfile")?.addEventListener("click",()=>toast("Profil berhasil disimpan.")),100);}

function adminDashboard(){
  accountShell("Dashboard Super Admin","dashboard",`<div class="stats-grid"><div class="stat-card"><i class="bi bi-calendar-event"></i><span>Total Acara</span><strong>6</strong></div><div class="stat-card"><i class="bi bi-people"></i><span>Pengguna</span><strong>248</strong></div><div class="stat-card"><i class="bi bi-receipt"></i><span>Pemesanan</span><strong>${314+state.bookings.length}</strong></div><div class="stat-card"><i class="bi bi-cash-stack"></i><span>Pendapatan Demo</span><strong>${rupiah(74650000+state.bookings.reduce((s,b)=>s+b.total,0)).replace("Rp","Rp ")}</strong></div></div><div class="row g-3 mt-1"><div class="col-lg-8"><div class="table-card"><div class="p-3 border-bottom"><strong>Transaksi Terbaru</strong></div><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Booking</th><th>Acara</th><th>Status</th><th>Total</th></tr></thead><tbody><tr><td>PKT-7A92</td><td>Pink Pop Festival</td><td><span class="status paid">Paid</span></td><td>Rp505.000</td></tr><tr><td>PKT-1Q43</td><td>Dreamy Night Concert</td><td><span class="status pending">Pending</span></td><td>Rp705.000</td></tr></tbody></table></div></div></div><div class="col-lg-4"><div class="table-card p-3"><strong>Ringkasan Status</strong><div class="mt-3"><div class="d-flex justify-content-between mb-2"><span>Paid</span><strong>268</strong></div><div class="progress mb-3" style="height:8px"><div class="progress-bar bg-success" style="width:85%"></div></div><div class="d-flex justify-content-between mb-2"><span>Pending</span><strong>31</strong></div><div class="progress mb-3" style="height:8px"><div class="progress-bar bg-warning" style="width:35%"></div></div><div class="d-flex justify-content-between mb-2"><span>Expired</span><strong>15</strong></div></div></div></div></div>`);
}

function organizerDashboard(){accountShell("Dashboard Organizer","dashboard",`<div class="stats-grid"><div class="stat-card"><i class="bi bi-calendar-event"></i><span>Acara Saya</span><strong>3</strong></div><div class="stat-card"><i class="bi bi-ticket-perforated"></i><span>Tiket Terjual</span><strong>184</strong></div><div class="stat-card"><i class="bi bi-box-seam"></i><span>Tiket Tersedia</span><strong>416</strong></div><div class="stat-card"><i class="bi bi-cash"></i><span>Penjualan</span><strong>Rp64,8 jt</strong></div></div><div class="table-card"><div class="p-3 border-bottom d-flex justify-content-between"><strong>Acara Saya</strong><button class="btn btn-sm btn-pink" id="newEventDemo">Tambah Acara</button></div><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Acara</th><th>Penjualan</th><th>Ketersediaan</th><th>Status</th></tr></thead><tbody>${EVENTS.slice(0,3).map(e=>`<tr><td><strong>${e.title}</strong><div class="text-muted small">${e.fullDate}</div></td><td>${e.sold} tiket</td><td>${100-e.sold} tersisa</td><td><span class="status published">Published</span></td></tr>`).join("")}</tbody></table></div></div>`);setTimeout(()=>document.getElementById("newEventDemo")?.addEventListener("click",()=>toast("Form tambah acara siap dikembangkan.")),100);}

function officerPage(){app.innerHTML=`<section class="officer-shell"><div class="d-flex justify-content-between align-items-center mb-4"><div><p class="eyebrow mb-1">Check-in</p><h3 class="mb-0">Validasi Tiket</h3></div><button class="btn btn-outline-pink" data-route="customer">Dashboard</button></div><div class="detail-card mb-3"><label class="form-label">Pilih acara ditugaskan</label><select class="form-select" id="officerEvent">${EVENTS.slice(0,3).map(e=>`<option>${e.title}</option>`).join("")}</select></div><div class="row g-3"><div class="col-lg-7"><div class="scan-box"><div><div class="scan-icon"><i class="bi bi-qr-code-scan"></i></div><strong>Arahkan kamera ke QR tiket</strong><p class="text-muted small mb-0">Kamera membutuhkan izin browser</p></div></div></div><div class="col-lg-5"><div class="detail-card h-100"><h6>Pencarian Manual</h6><p class="text-muted small">Gunakan ini bila kamera tidak tersedia.</p><input class="form-control" id="ticketCode" placeholder="Contoh: TKT-AB12-1"><button class="btn btn-pink w-100 mt-2" id="validateTicket">Validasi Tiket</button><div id="validationResult" class="mt-3"></div></div></div></div></section>`;document.getElementById("validateTicket").addEventListener("click",()=>{const code=document.getElementById("ticketCode").value.trim();const found=state.bookings.flatMap(b=>b.tickets).find(t=>t.code===code);const result=document.getElementById("validationResult");if(!code){result.innerHTML=`<div class="alert alert-warning">Masukkan kode tiket.</div>`;}else if(!found){result.innerHTML=`<div class="alert alert-danger"><strong>Validasi gagal</strong><br>Tiket tidak ditemukan.</div>`;}else if(found.status==="Used"){result.innerHTML=`<div class="alert alert-warning"><strong>Already used</strong><br>Tiket sudah digunakan.</div>`;}else{found.status="Used";localStorage.setItem("ticketin_bookings",JSON.stringify(state.bookings));result.innerHTML=`<div class="alert alert-success"><strong>Valid - check-in diterima</strong><br>${escapeHtml(found.attendee)}<br>Kode: ${code}</div>`;}});}

function adminSimple(title,type) {
  accountShell(title,type==="user"?"users":type==="event"?"events":"reports",`<div class="filter-bar" style="grid-template-columns:2fr 1fr auto"><input class="form-control" placeholder="Cari ${type==="user"?"pengguna":type==="event"?"acara":"laporan"}..."><select class="form-select"><option>Semua status</option><option>Aktif</option><option>Aktif tidak aktif</option></select><button class="btn btn-pink">Cari</button></div><div class="table-card"><div class="table-responsive"><table class="table align-middle"><thead><tr>${type==="user"?"<th>Pengguna</th><th>Email</th><th>Role</th><th>Status</th>":type==="event"?"<th>Acara</th><th>Organizer</th><th>Tanggal</th><th>Status</th>":"<th>Laporan</th><th>Periode</th><th>Jumlah</th><th>Status</th>"}</tr></thead><tbody>${type==="user"?`<tr><td>Alya Putri</td><td>customer@tiketin.demo</td><td>Customer</td><td><span class="status valid">Aktif</span></td></tr><tr><td>Rina Organizer</td><td>organizer@tiketin.demo</td><td>Organizer</td><td><span class="status valid">Aktif</span></td></tr>`:type==="event"?EVENTS.slice(0,4).map(e=>`<tr><td><strong>${e.title}</strong></td><td>${e.organizer}</td><td>${e.fullDate}</td><td><span class="status published">Published</span></td></tr>`).join(""):`<tr><td>Penjualan Tiket</td><td>Desember 2026</td><td>Rp74.650.000</td><td><span class="status valid">Selesai</span></td></tr><tr><td>Kehadiran Peserta</td><td>Desember 2026</td><td>184 peserta</td><td><span class="status valid">Selesai</span></td></tr>`}</tbody></table></div></div>`);
}

function aboutPage(){app.innerHTML=`<section class="section-pad"><div class="container" style="max-width:900px"><p class="eyebrow mb-2">Tentang TIKETIN</p><h1>Platform tiket yang sederhana dan menyenangkan.</h1><p class="lead text-muted mt-3">TIKETIN membantu pelanggan menemukan acara, memesan tiket, menerima e-ticket, dan melakukan check-in menggunakan QR secara terverifikasi.</p><div class="row g-3 mt-4"><div class="col-md-4"><div class="detail-card"><i class="bi bi-search text-danger fs-3"></i><h5 class="mt-3">Temukan</h5><p class="small text-muted">Cari acara berdasarkan nama, kategori, dan lokasi.</p></div></div><div class="col-md-4"><div class="detail-card"><i class="bi bi-ticket-perforated text-danger fs-3"></i><h5 class="mt-3">Pesan</h5><p class="small text-muted">Proses pemesanan jelas dan ringkas dalam beberapa langkah.</p></div></div><div class="col-md-4"><div class="detail-card"><i class="bi bi-qr-code text-danger fs-3"></i><h5 class="mt-3">Check-in</h5><p class="small text-muted">QR tiket individual mempermudah proses masuk acara.</p></div></div></div></div></section>${footer()}`;}

function bindEventClicks(){document.querySelectorAll("[data-event]").forEach(el=>el.addEventListener("click",()=>detailPage(el.dataset.event)));document.querySelectorAll("[data-view-ticket]").forEach(el=>el.addEventListener("click",()=>ticketsPage()));}

function bindRoutes() {
  document.addEventListener("click",ev=>{
    const el=ev.target.closest("[data-route]");
    if(!el)return;
    ev.preventDefault();
    const route=el.dataset.route;
    if(route==="home")homePage();
    else if(route==="events")eventsPage();
    else if(route==="about")aboutPage();
    else if(route==="login")loginPage();
    else if(route==="register")registerPage();
    else if(route==="customer")state.user?.role==="customer"?customerDashboard():loginPage();
    else if(route==="tickets")state.user?ticketsPage():loginPage();
    else if(route==="profile")state.user?profilePage():loginPage();
    else if(route==="admin")state.user?.role==="admin"?adminDashboard():loginPage();
    else if(route==="organizer")state.user?.role==="organizer"?organizerDashboard():loginPage();
    else if(route==="officer")state.user?.role==="officer"?officerPage():loginPage();
    else if(route==="admin-users")adminSimple("Data Pengguna","user");
    else if(route==="admin-events")adminSimple("Kelola Acara","event");
    else if(route==="admin-reports")adminSimple("Laporan","report");
    else if(route==="organizer-events")organizerDashboard();
    else if(route==="organizer-bookings")accountShell("Pemesanan Acara","dashboard",`<div class="table-card"><div class="p-3 border-bottom"><strong>Daftar Pemesanan</strong></div>${bookingTable(state.bookings.length?state.bookings:[{code:"PKT-7A92",event:"Pink Pop Festival",date:"18 Desember 2026",status:"Paid",total:505000}])}</div>`);
    else if(route==="organizer-attendees")accountShell("Daftar Peserta","attendees",`<div class="table-card"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Nama</th><th>Acara</th><th>Kategori</th><th>Status</th></tr></thead><tbody><tr><td>Alya Putri</td><td>Pink Pop Festival</td><td>Regular</td><td><span class="status valid">Valid</span></td></tr><tr><td>Reza Mahendra</td><td>Dreamy Night Concert</td><td>VIP</td><td><span class="status used">Used</span></td></tr></tbody></table></div></div>`);
    window.scrollTo({top:0,behavior:"smooth"});
  });
  document.getElementById("logoutBtn").addEventListener("click",()=>{state.user=null;localStorage.removeItem("ticketin_user");updateUserMenu();homePage();toast("Anda telah keluar.");});
  document.getElementById("searchShortcut").addEventListener("click",()=>eventsPage());
}

function toast(text){document.getElementById("toastText").textContent=text;bootstrap.Toast.getOrCreateInstance(document.getElementById("appToast"),{delay:3000}).show();}

bindRoutes();
updateUserMenu();
homePage();
