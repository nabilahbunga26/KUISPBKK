# Deploy TIKETIN ke InfinityFree

Paket deploy menempatkan CodeIgniter, dependency, dan folder writable di dalam
`htdocs`. Konfigurasi Apache melindungi direktori aplikasi, dependency, dan
data writable dari akses web langsung.

## 1. Siapkan hosting dan database

1. Masuk ke panel InfinityFree dan buat hosting account dengan subdomain yang
   tersedia.
2. Atur versi PHP ke 8.2 atau lebih baru dan pastikan ekstensi `intl`,
   `mbstring`, dan `mysqli` aktif.
3. Buat database MySQL dari panel. Catat hostname, nama database, username,
   dan password yang ditampilkan. Jangan membagikan nilai ini di chat.
4. Buka phpMyAdmin untuk database tersebut, pilih **Import**, lalu unggah
   `DATABASE-TIKETIN-DEMO.sql`.

## 2. Unggah file aplikasi

1. Ekstrak `TIKETIN-InfinityFree-Upload.zip` di komputer.
2. Unggah **isi** folder hasil ekstrak ke `htdocs` melalui FTP. Gunakan
   kredensial FTP yang disediakan panel dan jangan menaruhnya di source code.
3. Pastikan `index.php`, `.htaccess`, `app`, `vendor`, `writable`, dan
   `assets` berada langsung di dalam `htdocs`, bukan di folder tambahan.
4. Salin `.env.example` menjadi `.env` di dalam `htdocs`.
5. Edit `.env` dan sesuaikan:

   ```ini
   CI_ENVIRONMENT = production
   app.baseURL = 'https://SUBDOMAIN-AKTUAL/'
   database.default.hostname = HOSTNAME-DATABASE
   database.default.database = NAMA-DATABASE
   database.default.username = USERNAME-DATABASE
   database.default.password = PASSWORD-DATABASE
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   database.default.DBDebug = false
   ```

   Ganti seluruh nilai contoh dengan nilai dari panel dan gunakan URL persis
   yang diberikan untuk subdomain. Aktifkan SSL gratis dari panel sebelum
   memakai `https`.

## 3. Verifikasi dan amankan

- Buka beranda, katalog acara, detail acara, dan halaman registrasi.
- Uji masuk dan keluar akun, lalu periksa dashboard berdasarkan role.
- Seeder demo menyediakan akun dengan password awal `demo123`. Karena situs
  ini publik, ganti password semua akun demo segera setelah deploy, khususnya
  Admin. Jangan gunakan password demo untuk aktivitas nyata.
- Pembayaran masih simulasi; jangan gunakan untuk memproses uang sungguhan.
- Jangan unggah `.env`, dump database berisi data nyata, atau data pengguna
  lokal ke repositori maupun chat.
