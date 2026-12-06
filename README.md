# BerasMart

BerasMart adalah aplikasi web berbasis Laravel untuk pengelolaan penjualan grosir beras. Aplikasi ini mencakup proses manajemen produk, stok masuk, transaksi penjualan, laporan, katalog publik, rekomendasi beras, serta autentikasi admin dan pelanggan.

## Teknologi yang Digunakan

- Laravel 12 / PHP 8.4
- Blade templating
- MySQL / MariaDB
- Eloquent ORM
- Laravel routing, validation, session, auth
- Custom Blade views dengan desain responsif

## Fitur Utama

- Autentikasi admin dan pelanggan dengan role-based access
- Kelola produk dan harga
- Pencatatan stok masuk dan histori penerimaan barang
- Proses penjualan dengan pengurangan stok otomatis
- Laporan penjualan harian, omzet, dan top produk terlaris
- Katalog produk publik untuk pelanggan
- Rekomendasi beras berbasis aturan skor dan kriteria kebutuhan
- Dashboard admin untuk ringkasan operasional

## Struktur Aplikasi

- `app/Http/Controllers` — logika bisnis, autentikasi, transaksi, laporan
- `app/Models` — model Eloquent untuk produk, stok, transaksi, dan user
- `resources/views` — antarmuka Blade untuk admin, pelanggan, laporan, katalog
- `routes/web.php` — routing aplikasi
- `database/migrations` — skema basis data
- `tests/Feature` — pengujian fungsional utama

## Menjalankan Proyek

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Kemudian buka:

- http://127.0.0.1:8000

## Hak Akses

- Admin: dapat mengelola produk, stok, transaksi, laporan, dan dashboard
- Pelanggan: dapat mendaftar, login, dan melihat katalog umum
- Role admin tidak dapat dipilih dari form pendaftaran publik

## Catatan Keamanan

- Validasi input dilakukan di controller
- CSRF dipakai pada form Blade
- Middleware admin digunakan untuk memproteksi route sensitif
- Perubahan migration yang sudah dijalankan tidak dihapus secara sembarangan

## Status Saat Ini

Proyek telah melalui audit autentikasi, route, stok masuk, penjualan, dashboard, dan dokumentasi awal. Pengujian yang saat ini diverifikasi menggunakan Laravel test suite tetap dijaga agar tidak mengubah data pengembangan atau skema yang sudah berjalan.
