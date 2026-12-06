<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\TransaksiPenjualan;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();

        $totalStok = Produk::sum('stok');

        $pesananStatusCounts = Pesanan::query()
            ->selectRaw('status, COUNT(*) AS aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status')
            ->map(fn ($count) => (int) $count);
        $totalPesananPelanggan = $pesananStatusCounts->sum();

        $pesananDibayar = Pesanan::query()->where('status', 'dibayar');
        $totalTransaksi = TransaksiPenjualan::count()
            + (clone $pesananDibayar)->count();

        $omzetQuery = TransaksiPenjualan::query()
            ->select('total_harga')
            ->unionAll((clone $pesananDibayar)->select('total_harga'));
        $totalOmzet = DB::query()
            ->fromSub($omzetQuery, 'penjualan')
            ->sum('total_harga');

        $produkTerbaru = Produk::latest()
            ->take(5)
            ->get();

        $pesananTerbaru = Pesanan::query()
            ->with(['pelanggan:id,name', 'items:id,pesanan_id,nama_produk,berat_kg,jumlah'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $transaksiTerbaru = TransaksiPenjualan::with('produk')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalStok',
            'totalPesananPelanggan',
            'pesananStatusCounts',
            'totalTransaksi',
            'totalOmzet',
            'produkTerbaru',
            'pesananTerbaru',
            'transaksiTerbaru'
        ));
    }
}
