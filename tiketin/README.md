# TIKETIN - CodeIgniter 4

Aplikasi pemesanan tiket acara berbasis CodeIgniter 4, MySQL/MariaDB, dan Bootstrap 5.

## Persyaratan
- PHP 8.2+
- Ekstensi `intl`, `mbstring`, `zip`, `mysqli`
- MySQL atau MariaDB
- Composer

## Menjalankan
```powershell
Set-Location "C:\Users\LENOVO\Downloads\KUIS PBKK\tiketin"
C:\xampp\mysql\bin\mysqld.exe --console
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS tiketin CHARACTER SET utf8mb4;"
C:\xampp\php\php.exe spark migrate
C:\xampp\php\php.exe spark db:seed TicketinSeeder
Set-Location public
C:\xampp\php\php.exe -S 127.0.0.1:8081
```

Buka `http://127.0.0.1:8081`.

## Deploy Gratis ke InfinityFree
Ikuti [panduan deploy InfinityFree](DEPLOY-INFINITYFREE.md). Paket unggah dan
dump database demo disiapkan terpisah; jangan unggah `.env` lokal. Situs publik
harus menggunakan password baru untuk seluruh akun demo, terutama Admin.

## Akun Demo
Password seluruh akun: `demo123`
- Customer: `customer@tiketin.demo`
- Organizer: `organizer@tiketin.demo`
- Officer: `officer@tiketin.demo`
- Admin: `admin@tiketin.demo`

## Struktur Penting
- `app/Controllers` - koordinasi request
- `app/Models` - akses data
- `app/Filters` - autentikasi dan role
- `app/Services` - tempat logika transaksi kompleks
- `app/Database/Migrations` - skema database
- `app/Database/Seeds` - data demo
- `app/Views` - antarmuka Bootstrap

## Status Implementasi
Tersedia: catalog, detail acara, registrasi/login, RBAC, migration/seed, reservasi atomik, pembayaran demo, penerbitan e-ticket, dashboard role, dan validasi check-in server.

Belum production-ready: payment gateway nyata, webhook signature provider, PDF/QR visual library, email, upload poster, dan ekspor laporan. QR visual yang digunakan pada tiket produksi tetap memerlukan library QR terpelihara.

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds a composer-installable app starter.
It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Installation & updates

`composer create-project codeigniter4/appstarter` then `composer update` whenever
there is a new release of the framework.

When updating, check the release notes to see if there are any changes you might need to apply
to your `app` folder. The affected files can be copied or merged from
`vendor/codeigniter4/framework/app`.

## Setup

Copy `env` to `.env` and tailor for your app, specifically the baseURL
and any database settings.

## Important Change with index.php

`index.php` is no longer in the root of the project! It has been moved inside the *public* folder,
for better security and separation of components.

This means that you should configure your web server to "point" to your project's *public* folder, and
not to the project root. A better practice would be to configure a virtual host to point there. A poor practice would be to point your web server to the project root and expect to enter *public/...*, as the rest of your logic and the
framework are exposed.

**Please** read the user guide for a better explanation of how CI4 works!

## Repository Management

We use GitHub issues, in our main repository, to track **BUGS** and to track approved **DEVELOPMENT** work packages.
We use our [forum](http://forum.codeigniter.com) to provide SUPPORT and to discuss
FEATURE REQUESTS.

This repository is a "distribution" one, built by our release preparation script.
Problems with it can be raised on our forum, or as issues in the main repository.

## Server Requirements

PHP version 8.2 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> - The end of life date for PHP 7.4 was November 28, 2022.
> - The end of life date for PHP 8.0 was November 26, 2023.
> - The end of life date for PHP 8.1 was December 31, 2025.
> - If you are still using below PHP 8.2, you should upgrade immediately.
> - The end of life date for PHP 8.2 will be December 31, 2026.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library
