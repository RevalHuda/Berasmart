
<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardNotificationController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KaryawanDashboardController;
use App\Http\Controllers\KaryawanTokoAuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangBelanjaController;
use App\Http\Controllers\LaporanPenjualanController;
use App\Http\Controllers\PelangganAuthController;
use App\Http\Controllers\PelangganDashboardController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PergerakanStokController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PesananDashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\RekomendasiBerasController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\TransaksiPenjualanController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\KaryawanTokoMiddleware;
use App\Http\Middleware\PelangganMiddleware;
use App\Http\Middleware\RekomendasiAccessMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('beranda');

Route::get('/login', [PelangganAuthController::class, 'showLogin'])
    ->name('login');

Route::middleware(AdminMiddleware::class)->group(function () {
    Route::get('/owner/notifikasi', [DashboardNotificationController::class, 'ownerIndex'])
        ->name('owner.notifikasi.index');
    Route::get('/owner/notifikasi/{notification}/buka', [DashboardNotificationController::class, 'ownerOpen'])
        ->name('owner.notifikasi.open');
    Route::post('/owner/notifikasi/{notification}/baca', [DashboardNotificationController::class, 'ownerRead'])
        ->name('owner.notifikasi.read');
    Route::post('/owner/notifikasi/baca-semua', [DashboardNotificationController::class, 'ownerReadAll'])
        ->name('owner.notifikasi.read-all');

    Route::get('/owner/pesanan', [PesananDashboardController::class, 'ownerIndex'])
        ->name('owner.pesanan.index');

    Route::get('/owner/pesanan/{pesanan}/cetak', [PesananDashboardController::class, 'ownerCetak'])
        ->whereNumber('pesanan')
        ->name('owner.pesanan.cetak');

    Route::get('/owner/pesanan/{pesanan}', [PesananDashboardController::class, 'ownerShow'])
        ->whereNumber('pesanan')
        ->name('owner.pesanan.show');

    // Riwayat stok
    Route::get('/riwayat-stok', [PergerakanStokController::class, 'index'])
        ->name('pergerakan-stok.index');

    // Pengelolaan produk
    Route::get('/produk', [ProdukController::class, 'index'])
        ->name('produk.index');

    Route::get('/produk/tambah', [ProdukController::class, 'create'])
        ->name('produk.create');

    Route::post('/produk', [ProdukController::class, 'store'])
        ->name('produk.store');

    Route::get('/produk/{produk}/edit', [ProdukController::class, 'edit'])
        ->name('produk.edit');

    Route::put('/produk/{produk}', [ProdukController::class, 'update'])
        ->name('produk.update');

    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])
        ->name('produk.destroy');

    // Stok masuk
    Route::get('/stok-masuk', [StokMasukController::class, 'index'])
        ->name('stok-masuk.index');

    Route::get('/stok-masuk/tambah', [StokMasukController::class, 'create'])
        ->name('stok-masuk.create');

    Route::post('/stok-masuk', [StokMasukController::class, 'store'])
        ->name('stok-masuk.store');

    // Transaksi penjualan
    Route::get('/transaksi', [TransaksiPenjualanController::class, 'index'])
        ->name('transaksi.index');

    Route::get('/transaksi/tambah', [TransaksiPenjualanController::class, 'create'])
        ->name('transaksi.create');

    Route::post('/transaksi', [TransaksiPenjualanController::class, 'store'])
        ->name('transaksi.store');

    Route::get('/transaksi/{transaksi}/cetak', [TransaksiPenjualanController::class, 'cetak'])
        ->whereNumber('transaksi')
        ->name('transaksi.cetak');

    // Laporan penjualan
    Route::get('/laporan-penjualan', [
        LaporanPenjualanController::class,
        'index',
    ])->name('laporan-penjualan.index');

    Route::get('/karyawan/akun', [KaryawanController::class, 'index'])
        ->name('karyawan.index');

    Route::get('/karyawan/akun/tambah', [KaryawanController::class, 'create'])
        ->name('karyawan.create');

    Route::post('/karyawan/akun', [KaryawanController::class, 'store'])
        ->name('karyawan.store');

    Route::get('/karyawan/akun/{user}/edit', [KaryawanController::class, 'edit'])
        ->name('karyawan.edit');

    Route::put('/karyawan/akun/{user}', [KaryawanController::class, 'update'])
        ->name('karyawan.update');

    Route::delete('/karyawan/akun/{user}', [KaryawanController::class, 'destroy'])
        ->name('karyawan.destroy');

    Route::get('/owner/dashboard', [
        AdminDashboardController::class,
        'index',
    ])->name('owner.dashboard');

    // Legacy admin dashboard URL kept for compatibility with older owner/admin flows.
    Route::get('/admin/dashboard', [
        AdminDashboardController::class,
        'index',
    ])->name('admin.dashboard');
});

Route::middleware(KaryawanTokoMiddleware::class)->group(function () {
    Route::get('/karyawan/notifikasi', [DashboardNotificationController::class, 'karyawanIndex'])
        ->name('karyawan.notifikasi.index');
    Route::get('/karyawan/notifikasi/{notification}/buka', [DashboardNotificationController::class, 'karyawanOpen'])
        ->name('karyawan.notifikasi.open');
    Route::post('/karyawan/notifikasi/{notification}/baca', [DashboardNotificationController::class, 'karyawanRead'])
        ->name('karyawan.notifikasi.read');
    Route::post('/karyawan/notifikasi/baca-semua', [DashboardNotificationController::class, 'karyawanReadAll'])
        ->name('karyawan.notifikasi.read-all');

    Route::get('/karyawan/pesanan', [PesananDashboardController::class, 'karyawanIndex'])
        ->name('karyawan.pesanan.index');

    Route::get('/karyawan/pesanan/{pesanan}/cetak', [PesananDashboardController::class, 'karyawanCetak'])
        ->whereNumber('pesanan')
        ->name('karyawan.pesanan.cetak');

    Route::get('/karyawan/pesanan/{pesanan}', [PesananDashboardController::class, 'karyawanShow'])
        ->whereNumber('pesanan')
        ->name('karyawan.pesanan.show');

    Route::get('/karyawan/dashboard', [
        KaryawanDashboardController::class,
        'index',
    ])->name('karyawan.dashboard');

    Route::get('/karyawan/transaksi', [
        TransaksiPenjualanController::class,
        'karyawanIndex',
    ])->name('karyawan.transaksi.index');

    Route::get('/karyawan/transaksi/tambah', [
        TransaksiPenjualanController::class,
        'karyawanCreate',
    ])->name('karyawan.transaksi.create');

    Route::post('/karyawan/transaksi', [
        TransaksiPenjualanController::class,
        'karyawanStore',
    ])->name('karyawan.transaksi.store');

    Route::get('/karyawan/transaksi/{transaksi}/cetak', [
        TransaksiPenjualanController::class,
        'karyawanCetak',
    ])->whereNumber('transaksi')->name('karyawan.transaksi.cetak');

    Route::get('/karyawan/produk', [
        ProdukController::class,
        'karyawanIndex',
    ])->name('karyawan.produk.index');

    Route::get('/karyawan/produk/tambah', [
        ProdukController::class,
        'karyawanCreate',
    ])->name('karyawan.produk.create');

    Route::post('/karyawan/produk', [
        ProdukController::class,
        'karyawanStore',
    ])->name('karyawan.produk.store');

    Route::get('/karyawan/produk/{produk}/edit', [
        ProdukController::class,
        'karyawanEdit',
    ])->name('karyawan.produk.edit');

    Route::put('/karyawan/produk/{produk}', [
        ProdukController::class,
        'karyawanUpdate',
    ])->name('karyawan.produk.update');

    Route::delete('/karyawan/produk/{produk}', [
        ProdukController::class,
        'karyawanDestroy',
    ])->name('karyawan.produk.destroy');

    Route::get('/karyawan/stok', [
        PergerakanStokController::class,
        'karyawanIndex',
    ])->name('karyawan.stok.index');

    Route::get('/karyawan/stok-masuk', [
        StokMasukController::class,
        'karyawanIndex',
    ])->name('karyawan.stok-masuk.index');

    Route::get('/karyawan/stok-masuk/tambah', [
        StokMasukController::class,
        'karyawanCreate',
    ])->name('karyawan.stok-masuk.create');

    Route::post('/karyawan/stok-masuk', [
        StokMasukController::class,
        'karyawanStore',
    ])->name('karyawan.stok-masuk.store');
});

// Route pelanggan
Route::middleware(PelangganMiddleware::class)->group(function () {
    Route::get('/pelanggan/dashboard', [
        PelangganDashboardController::class,
        'index',
    ])->name('pelanggan.dashboard');

    // Pesanan
    Route::get('/pesanan', [PesananController::class, 'index'])
        ->name('pesanan.index');

    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])
        ->name('pesanan.show');

    Route::post('/pesanan/{pesanan}/batal', [
        PesananController::class,
        'cancel',
    ])->name('pesanan.cancel');

    // Pembayaran Midtrans
    Route::post('/pesanan/{pesanan}/bayar', [
        PembayaranController::class,
        'bayar',
    ])->name('pesanan.bayar');

    // Katalog
    Route::get('/katalog', [
        KatalogController::class,
        'index',
    ])->name('katalog.index');

    Route::get('/katalog/{produk}', [
        KatalogController::class,
        'show',
    ])->name('katalog.show');

    // Keranjang belanja
    Route::get('/keranjang', [KeranjangBelanjaController::class, 'index'])
        ->name('keranjang.index');

    Route::post('/keranjang/produk/{produk}', [
        KeranjangBelanjaController::class,
        'store',
    ])->name('keranjang.items.store');

    Route::patch('/keranjang/produk/{produk}', [
        KeranjangBelanjaController::class,
        'update',
    ])->name('keranjang.items.update');

    Route::delete('/keranjang/produk/{productId}', [
        KeranjangBelanjaController::class,
        'destroy',
    ])->whereNumber('productId')->name('keranjang.items.destroy');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');
});

// Notifikasi pembayaran dari Midtrans
// Route ini berada di luar middleware pelanggan.
Route::post('/midtrans/notifikasi', [
    PembayaranController::class,
    'notifikasi',
])->name('midtrans.notifikasi');

// Rekomendasi beras
Route::middleware(RekomendasiAccessMiddleware::class)->group(function () {
    Route::get('/rekomendasi-beras', [
        RekomendasiBerasController::class,
        'index',
    ])->name('rekomendasi.index');

    Route::post('/rekomendasi-beras', [
        RekomendasiBerasController::class,
        'proses',
    ])->name('rekomendasi.proses');
});

// Autentikasi pelanggan
Route::get('/pelanggan/login', [
    PelangganAuthController::class,
    'showLogin',
])->name('pelanggan.login');

Route::post('/pelanggan/login', [
    PelangganAuthController::class,
    'login',
])->middleware('throttle:auth-login')->name('pelanggan.login.process');

Route::get('/pelanggan/register', [
    PelangganAuthController::class,
    'showRegister',
])->name('pelanggan.register');

Route::post('/pelanggan/register', [
    PelangganAuthController::class,
    'register',
])->name('pelanggan.register.process');

Route::post('/pelanggan/logout', [
    PelangganAuthController::class,
    'logout',
])->name('pelanggan.logout');

// Autentikasi admin / owner
Route::get('/admin/login', [
    AdminAuthController::class,
    'showLogin',
])->name('admin.login');

Route::post('/admin/login', [
    AdminAuthController::class,
    'login',
])->middleware('throttle:auth-login')->name('admin.login.process');

Route::post('/admin/logout', [
    AdminAuthController::class,
    'logout',
])->name('admin.logout');

// Autentikasi karyawan toko
Route::get('/karyawan/login', [
    KaryawanTokoAuthController::class,
    'showLogin',
])->name('karyawan.login');

Route::post('/karyawan/login', [
    KaryawanTokoAuthController::class,
    'login',
])->middleware('throttle:auth-login')->name('karyawan.login.process');

Route::post('/karyawan/logout', [
    KaryawanTokoAuthController::class,
    'logout',
])->name('karyawan.logout');
