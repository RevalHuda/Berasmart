# Panduan Pengguna BerasMart

## 1. Login Admin

1. Buka halaman admin login di `/admin/login`.
2. Masukkan email dan password admin.
3. Sistem memeriksa role user. Jika akun bukan admin, login akan ditolak.

## 2. Login Pelanggan

1. Buka halaman `/pelanggan/login`.
2. Masukkan email dan password pelanggan.
3. Setelah login, pengguna diarahkan ke beranda.

## 3. Registrasi Pelanggan

1. Buka `/pelanggan/register`.
2. Masukkan nama lengkap, email, password, dan konfirmasi password.
3. Role pengguna otomatis ditetapkan sebagai pelanggan.
4. Role admin tidak dapat dipilih dari form registrasi publik.

## 4. Kelola Produk

Admin dapat:

- menambah produk baru
- melihat daftar produk
- mengubah informasi produk
- menghapus produk yang tidak diperlukan

Setiap produk memiliki data seperti nama, jenis beras, kualitas, berat, harga, dan stok.

## 5. Stok Masuk

Admin mencatat penerimaan stok dari supplier dengan:

- produk terkait
- nama supplier
- jumlah kemasan
- harga beli per kemasan
- tanggal masuk
- catatan opsional

Sistem akan menambah stok produk secara otomatis jika data valid.

## 6. Transaksi Penjualan

Admin dapat mencatat transaksi:

- memilih produk
- memasukkan nama pembeli
- jumlah kemasan
- uang yang dibayarkan
- metode pembayaran

Sistem menghitung total harga di server dan akan menolak transaksi dengan stok yang tidak cukup.

## 7. Laporan Penjualan

Dapat menampilkan:

- total omzet
- jumlah transaksi
- total kemasan terjual
- grafik harian penjualan
- produk terlaris

Filter tanggal tersedia untuk periode laporan tertentu.

## 8. Katalog Publik

Pelanggan dapat membuka katalog untuk mencari produk berdasarkan nama atau jenis beras. Fitur pencarian dan filter jenis beras tersedia.

## 9. Rekomendasi Beras

Fitur ini merupakan sistem rekomendasi berbasis aturan, bukan machine learning. Input yang dibutuhkan:

- jenis beras
- kualitas
- anggaran maksimal
- kebutuhan dalam kilogram

Sistem menghitung skor berdasarkan kesesuaian jenis, kualitas, harga, dan stok.

## 10. Logout

Semua pengguna dapat logout melalui tombol logout yang tersedia di halaman terkait. Setelah logout, sesi akan dihapus dan token sesi baru dibuat.
