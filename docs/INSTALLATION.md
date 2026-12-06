# Panduan Instalasi BerasMart

## Persyaratan

- PHP 8.4+
- Composer
- MySQL/MariaDB
- Web server lokal atau Laravel built-in server

## 1. Clone atau buka proyek

```bash
cd c:/laragon/www/berasmart
```

## 2. Instal dependensi

```bash
composer install
```

## 3. Siapkan environment

Salin file konfigurasi environment dan lakukan pengaturan database.

```bash
cp .env.example .env
php artisan key:generate
```

Ubah konfigurasi database pada `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=berasmart_db
DB_USERNAME=root
DB_PASSWORD=
```

## 4. Jalankan migrasi

```bash
php artisan migrate
```

> Proses migrasi dilakukan dengan aman. Tidak digunakan `migrate:fresh` atau `db:wipe` untuk menjaga data pengembangan tetap utuh.

## 5. Buat akun administrator

Seeder tidak membuat akun atau password bawaan. Setelah migrasi selesai, jalankan perintah interaktif berikut untuk membuat admin:

```bash
php artisan admin:create
```

Masukkan email dan nama admin, lalu password minimal 12 karakter beserta konfirmasinya. Password dimasukkan secara tersembunyi. Jika email sudah dimiliki akun admin, akun tersebut tidak diubah; jika dimiliki role lain, proses ditolak.

## 6. Jalankan aplikasi

```bash
php artisan serve
```

Akses aplikasi di:

- http://127.0.0.1:8000

## 7. Pengujian awal

```bash
php artisan test
```

## 8. Masalah umum

- Jika error database, pastikan MySQL aktif dan nama database sesuai.
- Jika session/login error, hapus cache Laravel:

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```
