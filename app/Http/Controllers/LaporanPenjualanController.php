<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\TransaksiPenjualan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanPenjualanController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
        ]);

        $tanggalAwal = $validated['tanggal_awal'] ?? now()->toDateString();
        $tanggalAkhir = $validated['tanggal_akhir'] ?? now()->toDateString();

        $transaksiQuery = TransaksiPenjualan::query()
            ->whereDate('tanggal_transaksi', '>=', $tanggalAwal)
            ->whereDate('tanggal_transaksi', '<=', $tanggalAkhir);

        $pesananDibayarQuery = Pesanan::query()
            ->where('status', 'dibayar')
            ->whereDate(DB::raw('COALESCE(paid_at, created_at)'), '>=', $tanggalAwal)
            ->whereDate(DB::raw('COALESCE(paid_at, created_at)'), '<=', $tanggalAkhir);

        $totalOmzetQuery = (clone $transaksiQuery)
            ->select('total_harga')
            ->unionAll((clone $pesananDibayarQuery)->select('total_harga'));

        $totalOmzet = DB::query()
            ->fromSub($totalOmzetQuery, 'penjualan')
            ->sum('total_harga');
        $jumlahTransaksi = (clone $transaksiQuery)->count()
            + (clone $pesananDibayarQuery)->count();

        $pesananItemsQuery = PesananItem::query()
            ->join('pesanans', 'pesanan_items.pesanan_id', '=', 'pesanans.id')
            ->where('pesanans.status', 'dibayar')
            ->whereDate(
                DB::raw('COALESCE(pesanans.paid_at, pesanans.created_at)'),
                '>=',
                $tanggalAwal
            )
            ->whereDate(
                DB::raw('COALESCE(pesanans.paid_at, pesanans.created_at)'),
                '<=',
                $tanggalAkhir
            );

        $totalKemasan = (clone $transaksiQuery)->sum('jumlah')
            + (clone $pesananItemsQuery)->sum('pesanan_items.jumlah');

        $penjualanKasirHarian = (clone $transaksiQuery)
            ->selectRaw('DATE(tanggal_transaksi) as tanggal')
            ->selectRaw('SUM(total_harga) as omzet')
            ->selectRaw('SUM(jumlah) as jumlah_kemasan')
            ->groupBy(DB::raw('DATE(tanggal_transaksi)'));

        $penjualanPesananHarian = (clone $pesananDibayarQuery)
            ->selectRaw('DATE(COALESCE(paid_at, created_at)) as tanggal')
            ->selectRaw('SUM(total_harga) as omzet')
            ->selectRaw('0 as jumlah_kemasan')
            ->groupBy(DB::raw('DATE(COALESCE(paid_at, created_at))'));

        $jumlahPesananHarian = (clone $pesananItemsQuery)
            ->selectRaw('DATE(COALESCE(pesanans.paid_at, pesanans.created_at)) as tanggal')
            ->selectRaw('0 as omzet')
            ->selectRaw('SUM(pesanan_items.jumlah) as jumlah_kemasan')
            ->groupBy(DB::raw('DATE(COALESCE(pesanans.paid_at, pesanans.created_at))'));

        $penjualanHarianRows = $penjualanKasirHarian
            ->unionAll($penjualanPesananHarian)
            ->unionAll($jumlahPesananHarian);

        $penjualanHarian = DB::query()
            ->fromSub($penjualanHarianRows, 'penjualan_harian')
            ->select('tanggal')
            ->selectRaw('SUM(omzet) as omzet')
            ->selectRaw('SUM(jumlah_kemasan) as jumlah_kemasan')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $produkKasirQuery = (clone $transaksiQuery)
            ->join('produk', 'transaksi_penjualans.produk_id', '=', 'produk.id')
            ->select('produk.id as produk_id', 'produk.nama_produk')
            ->selectRaw('SUM(transaksi_penjualans.jumlah) as total_terjual')
            ->selectRaw('SUM(transaksi_penjualans.total_harga) as total_omzet')
            ->groupBy('produk.id', 'produk.nama_produk');

        $produkPesananQuery = (clone $pesananItemsQuery)
            ->select('pesanan_items.produk_id', 'pesanan_items.nama_produk')
            ->selectRaw('SUM(pesanan_items.jumlah) as total_terjual')
            ->selectRaw('SUM(pesanan_items.subtotal) as total_omzet')
            ->groupBy('pesanan_items.produk_id', 'pesanan_items.nama_produk');

        $produkTerlarisRows = $produkKasirQuery->unionAll($produkPesananQuery);

        $produkTerlaris = DB::query()
            ->fromSub($produkTerlarisRows, 'produk_terjual')
            ->select('produk_id', 'nama_produk')
            ->selectRaw('SUM(total_terjual) as total_terjual')
            ->selectRaw('SUM(total_omzet) as total_omzet')
            ->groupBy('produk_id', 'nama_produk')
            ->orderByDesc('total_terjual')
            ->limit(10)
            ->get();

        $labelsGrafik = $penjualanHarian->map(function ($item) {
            return Carbon::parse($item->tanggal)->format('d/m');
        });

        $nilaiGrafik = $penjualanHarian->pluck('omzet');

        $omzetMaksimum = max(1, (float) $nilaiGrafik->max());

        $jumlahTitik = $penjualanHarian->count();
        $lebarGrafik = 720;
        $tinggiGrafik = 260;
        $jarakKiri = 60;
        $jarakAtas = 20;
        $lebarPlot = 630;
        $tinggiPlot = 190;

        $titikGrafik = [];

        foreach ($penjualanHarian as $index => $item) {
            $x = $jarakKiri + (
                $jumlahTitik > 1
                    ? $index * $lebarPlot / ($jumlahTitik - 1)
                    : $lebarPlot / 2
            );

            $y = $jarakAtas + $tinggiPlot
                - ((float) $item->omzet / $omzetMaksimum * $tinggiPlot);

            $titikGrafik[] = [
                'x' => round($x, 2),
                'y' => round($y, 2),
                'label' => $labelsGrafik[$index],
                'omzet' => (float) $item->omzet,
            ];
        }

        $garisGrafik = collect($titikGrafik)
            ->map(fn ($titik) => $titik['x'].','.$titik['y'])
            ->implode(' ');

        return view('Laporan.index', compact(
            'tanggalAwal',
            'tanggalAkhir',
            'totalOmzet',
            'jumlahTransaksi',
            'totalKemasan',
            'penjualanHarian',
            'produkTerlaris',
            'titikGrafik',
            'garisGrafik',
            'omzetMaksimum'
        ));
    }
}
