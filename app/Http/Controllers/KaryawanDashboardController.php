<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\TransaksiPenjualan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KaryawanDashboardController extends Controller
{
    public function index()
    {
        abort_unless(Auth::check() && Auth::user()->isKaryawanToko(), 403);

        $karyawan = Auth::user();
        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();

        $transaksiHariIni = TransaksiPenjualan::query()
            ->whereBetween('tanggal_transaksi', [$todayStart, $todayEnd])
            ->select('total_harga');
        $pesananDibayarHariIni = Pesanan::query()
            ->where('status', 'dibayar')
            ->whereBetween(DB::raw('COALESCE(paid_at, created_at)'), [$todayStart, $todayEnd]);
        $totalTransaksiHariIni = (clone $transaksiHariIni)->count()
            + (clone $pesananDibayarHariIni)->count();
        $totalPenjualanHariIni = (float) DB::query()
            ->fromSub(
                (clone $transaksiHariIni)->unionAll(
                    (clone $pesananDibayarHariIni)->select('total_harga')
                ),
                'penjualan_hari_ini'
            )
            ->sum('total_harga');

        $jumlahPesananPerluDiproses = Pesanan::query()
            ->where('status', 'menunggu_pembayaran')
            ->count();
        $pesananStatusCounts = Pesanan::query()
            ->selectRaw('status, COUNT(*) AS aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status')
            ->map(fn ($count) => (int) $count);

        $jumlahProdukTersedia = Produk::query()
            ->where('stok', '>', 0)
            ->count();

        $transaksiTerbaru = TransaksiPenjualan::query()
            ->with('produk')
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $pesananTerbaru = Pesanan::query()
            ->with(['pelanggan:id,name', 'items'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('karyawan.dashboard', compact(
            'karyawan',
            'totalTransaksiHariIni',
            'totalPenjualanHariIni',
            'jumlahPesananPerluDiproses',
            'pesananStatusCounts',
            'jumlahProdukTersedia',
            'transaksiTerbaru',
            'pesananTerbaru',
        ));
    }
}
