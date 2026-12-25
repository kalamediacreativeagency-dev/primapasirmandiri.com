# Prima Pasir Mandiri – Custom PHP + SQLite CMS

Website standalone hasil migrasi 1:1 dari WordPress ke PHP 8 + SQLite lengkap dengan Admin CMS.

## Struktur Utama
- `index.php` – Front controller & routing (`/`, `/tentang`, `/katalog`, `/produk/{slug}`, `/artikel`, `/artikel/{slug}`, `/kontak`, `/sitemap.xml`)
- `config.php` – Konfigurasi database SQLite, CSRF, auth, upload helper
- `seed.php` & `data/wp_seed.json` – Auto-create & seed database SQLite saat kunjungan pertama
- `assets/css/style.css` – Design system (`#162238`, `#EF7416`, `Bebas Neue`, `Lato`)
- `views/` – Template halaman publik
- `admin/` – Panel Admin CMS (Produk, Artikel, FAQ, Pesan & Subscriber, Pengaturan)
- `uploads/` – Seluruh aset gambar asli

## Jalankan di Lokal
```bash
php -S 127.0.0.1:8099 router.php
```
- Website: `http://127.0.0.1:8099`
- Admin CMS: `http://127.0.0.1:8099/admin/login.php`
  - Default login: `admin-ppm` / `AdminPPM2026!` *(wajib ganti di menu **Pengaturan** saat live)*

## Deploy ke cPanel (Git™ Version Control)
1. Buka **cPanel → Git™ Version Control → Create**.
2. Clone URL: `https://github.com/kalamediacreativeagency-dev/primapasirmandiri.com.git`
3. Repository Path: `repositories/primapasirmandiri.com` *(otomatis di dalam home directory cPanel Anda)*
4. Setelah clone, klik **Manage → Pull or Deploy → Deploy HEAD Commit** (`.cpanel.yml` otomatis memakai `$HOME/public_html/primapasirmandiri.com/` tanpa hardcode username, dan tidak akan menimpa database SQLite live di `data/cms.sqlite`).
5. Pastikan versi PHP domain di cPanel minimal **PHP 8.0 / 8.2** dengan ekstensi `pdo_sqlite` aktif.
