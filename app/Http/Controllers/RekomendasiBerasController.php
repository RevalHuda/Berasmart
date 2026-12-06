<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class RekomendasiBerasController extends Controller
{
    public function index()
    {
        return view('rekomendasi.index', [
            'jenisBeras' => Produk::whereNotNull('jenis_beras')
                ->distinct()
                ->orderBy('jenis_beras')
                ->pluck('jenis_beras'),

            'daftarKualitas' => Produk::whereNotNull('kualitas')
                ->distinct()
                ->orderBy('kualitas')
                ->pluck('kualitas'),

            'sudahMencari' => false,
        ]);
    }

    public function proses(Request $request)
    {
        $request->validate([
            'jenis_beras' => 'required|string|max:100',
            'kualitas' => 'required|string|max:100',
            'anggaran' => 'required|numeric|min:1',
            'jumlah' => 'required|numeric|min:1',
        ]);

        $jenisBeras = $request->jenis_beras;
        $kualitas = $request->kualitas;
        $anggaran = (float) $request->anggaran;
        $jumlah = (float) $request->jumlah;

        $produkRekomendasi = Produk::where('stok', '>', 0)
            ->where('berat_kg', '>', 0)
            ->get()
            ->map(function ($produk) use (
                $jenisBeras,
                $kualitas,
                $anggaran,
                $jumlah
            ) {
                // Berat dan stok dianggap dalam satuan kemasan.
                $jumlahKemasan = (int) ceil(
                    $jumlah / $produk->berat_kg
                );

                $totalHarga = $jumlahKemasan * $produk->harga;

                $produk->jumlah_kemasan = $jumlahKemasan;
                $produk->total_rekomendasi = $totalHarga;

                // Stok harus mencukupi seluruh kebutuhan.
                $stokCukup = $produk->stok >= $jumlahKemasan;
                $anggaranCukup = $totalHarga <= $anggaran;

                // Kesesuaian jenis beras: 40 poin.
                $skorJenis = $produk->jenis_beras === $jenisBeras
                    ? 40
                    : 0;

                // Kesesuaian kualitas: 30 poin.
                $skorKualitas = $produk->kualitas === $kualitas
                    ? 30
                    : 0;

                // Harga sesuai anggaran: maksimal 20 poin.
                $skorHarga = 0;

                if ($anggaranCukup && $anggaran > 0) {
                    $skorHarga = 20 * (
                        1 - ($totalHarga / $anggaran)
                    );
                }

                // Stok cukup: 10 poin.
                $skorStok = $stokCukup ? 10 : 0;

                $produk->skor_rekomendasi = round(
                    $skorJenis + $skorKualitas +
                    $skorHarga + $skorStok,
                    2
                );

                $produk->layak_direkomendasikan =
                    $stokCukup && $anggaranCukup;

                return $produk;
            })
            ->filter(function ($produk) {
                return $produk->layak_direkomendasikan;
            })
            ->sortByDesc('skor_rekomendasi')
            ->values();

        return view('rekomendasi.index', [
            'jenisBeras' => Produk::whereNotNull('jenis_beras')
                ->distinct()
                ->orderBy('jenis_beras')
                ->pluck('jenis_beras'),

            'daftarKualitas' => Produk::whereNotNull('kualitas')
                ->distinct()
                ->orderBy('kualitas')
                ->pluck('kualitas'),

            'produkRekomendasi' => $produkRekomendasi,
            'jenisTerpilih' => $jenisBeras,
            'kualitasTerpilih' => $kualitas,
            'anggaran' => $anggaran,
            'jumlah' => $jumlah,
            'sudahMencari' => true,
        ]);
    }
}
