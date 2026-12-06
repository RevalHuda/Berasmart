# Desain Sistem BerasMart

## 1. Arsitektur Aplikasi

BerasMart dibangun dengan arsitektur Laravel MVC sederhana:

- Controller menangani request dan validasi
- Model Eloquent berisi relasi data dan logika domain dasar
- Blade view menampilkan antarmuka ke pengguna
- Middleware mengatur akses admin
- Database MySQL menyimpan data operasional

## 2. Entitas Utama

### Users

- id
- name
- email
- password
- role
- timestamps

Role yang dipakai:

- `admin`
- `pelanggan`

### Produk

- id
- nama_produk
- jenis_beras
- kualitas
- berat_kg
- harga
- stok
- deskripsi
- timestamps

### StokMasuk

- id
- produk_id
- nama_supplier
- jumlah
- harga_beli
- tanggal_masuk
- catatan
- timestamps

### TransaksiPenjualan

- id
- kode_transaksi
- produk_id
- nama_pelanggan
- jumlah
- harga_satuan
- total_harga
- uang_dibayar
- kembalian
- metode_pembayaran
- tanggal_transaksi
- timestamps

## 3. Relasi

```mermaid
erDiagram
    USERS ||--o{ TRANSAKSI_PENJUALAN : "opsional customer"
    PRODUK ||--o{ STOK_MASUK : "menerima stok"
    PRODUK ||--o{ TRANSAKSI_PENJUALAN : "terjual"

    USERS {
        bigint id
        string name
        string email
        string password
        string role
    }

    PRODUK {
        bigint id
        string nama_produk
        string jenis_beras
        string kualitas
        integer berat_kg
        decimal harga
        integer stok
    }

    STOK_MASUK {
        bigint id
        bigint produk_id
        string nama_supplier
        integer jumlah
        decimal harga_beli
        date tanggal_masuk
    }

    TRANSAKSI_PENJUALAN {
        bigint id
        string kode_transaksi
        bigint produk_id
        string nama_pelanggan
        integer jumlah
        decimal total_harga
        string metode_pembayaran
    }
```

## 4. Use Case Diagram

```mermaid
flowchart LR
    Admin[Admin]
    Pelanggan[Pelanggan]
    System[BerasMart System]

    Admin -->|Kelola produk| System
    Admin -->|Catat stok masuk| System
    Admin -->|Catat transaksi| System
    Admin -->|Lihat laporan| System
    Pelanggan -->|Login| System
    Pelanggan -->|Registrasi| System
    Pelanggan -->|Lihat katalog| System
    Pelanggan -->|Cek rekomendasi| System
```

## 5. Alur Bisnis Utama

### Admin

- login dengan role admin
- akses dashboard
- kelola produk dan stok
- catat penjualan
- melihat laporan dan grafik penjualan

### Pelanggan

- registrasi dan login
- melihat katalog produk
- mencari produk sesuai kebutuhan
- memakai rekomendasi berbasis kriteria kebutuhan

## 6. Keamanan dan Otorisasi

- `AdminMiddleware` memeriksa session dan role admin
- Route admin diproteksi pada middleware
- Registrasi publik hanya membuat user dengan role pelanggan
- Validasi input di controller mencegah data tidak valid
- CSRF aktif pada form Blade

## 7. Catatan Implementasi

- Fitur rekomendasi saat ini berbasis logika aturan dan skor, bukan model machine learning.
- Sistem menghitung total harga di server agar konsisten dengan stok dan log transaksi.
- Transaksi bersifat atomic menggunakan database transaction untuk menjaga integritas stok.
