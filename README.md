# TIKETIN

TIKETIN adalah aplikasi pemesanan tiket acara yang membantu pelanggan menemukan acara, memesan tiket, dan mengakses e-ticket. Proyek ini mencakup prototype frontend yang dapat dijalankan langsung di browser serta implementasi aplikasi berbasis CodeIgniter 4 dan MySQL di folder [`tiketin`](tiketin/).

## Website

**Demo online:** [https://tiketin-situs.infinityfreeapp.com/](https://tiketin-situs.infinityfreeapp.com/)

## Tampilan Website

![Halaman beranda TIKETIN](tiketin/screenshot/01-Belum-Masuk-Akun/01-Beranda.png)

## Anggota Kelompok

| Nama | NIM |
| --- | --- |
| Nabilah Bunga Sulistia | 5025241073 |
| Muhammad Akhdan Alwaafy | 5025241223 |

## Fitur Utama

- Menjelajahi, mencari, dan melihat detail acara serta kategori tiket.
- Registrasi, login, dan dashboard sesuai peran: Customer, Super Admin, Event Organizer, dan Ticket Officer.
- Pemesanan tiket dengan data peserta, jumlah tiket, ringkasan biaya, dan batas waktu pembayaran.
- Penerbitan e-ticket serta validasi tiket dan check-in.
- Dashboard untuk mengelola acara, pengguna, pesanan, peserta, dan laporan.
- Antarmuka responsif untuk desktop dan perangkat mobile.

## Teknologi

- Prototype frontend: HTML, CSS, JavaScript, Bootstrap, dan `localStorage` browser.
- Aplikasi backend: PHP 8.2+, CodeIgniter 4, MySQL/MariaDB, dan Bootstrap 5.

## Menjalankan Prototype Frontend

Buka `index.html` dengan browser modern, atau jalankan server PHP dari direktori utama repository:

```powershell
php -S 127.0.0.1:8080
```

Kemudian buka <http://127.0.0.1:8080>. Jika PHP belum tersedia di PATH, gunakan executable PHP dari instalasi XAMPP.

Untuk menjalankan aplikasi CodeIgniter, menyiapkan database, akun demo, dan informasi deployment, ikuti [`tiketin/README.md`](tiketin/README.md) serta [panduan deployment](tiketin/DEPLOY-INFINITYFREE.md).

## Catatan Demo

- Prototype frontend menyimpan data di browser menggunakan `localStorage`; data tidak dibagikan dengan database aplikasi backend.
- Pembayaran pada demo merupakan simulasi dan tidak memproses dana sungguhan.
- Gunakan akun demo yang dijelaskan di README aplikasi backend. Jangan memakai atau mengunggah kredensial pribadi untuk pengujian.
- Aplikasi belum siap untuk transaksi produksi. Pembayaran gateway dan webhook nyata, notifikasi email, serta beberapa kebutuhan operasional masih memerlukan integrasi dan pengujian tambahan.

## Kesimpulan

TIKETIN menyediakan alur utama pemesanan tiket acara dalam satu platform: pelanggan dapat menemukan acara, memilih tiket, menyelesaikan proses pemesanan, dan melihat e-ticket; penyelenggara dapat mengelola acara serta memantau pesanan; sementara petugas dapat memvalidasi tiket saat check-in. Prototype frontend menunjukkan alur dan antarmuka secara langsung, sedangkan aplikasi CodeIgniter 4 mengembangkan fungsi backend dengan database dan pembagian akses berdasarkan peran.

Dengan cakupan tersebut, proyek ini telah membentuk dasar sistem ticketing yang terintegrasi dan dapat digunakan sebagai prototype maupun bahan pengembangan lebih lanjut. Sebelum digunakan untuk transaksi nyata, aplikasi tetap perlu dilengkapi dan diuji untuk integrasi payment gateway, keamanan autentikasi dan konfigurasi produksi, notifikasi, serta pemindaian QR yang terhubung ke backend. Karena itu, demo online ditujukan untuk melihat dan mencoba fitur, bukan untuk melakukan pembayaran sungguhan.
