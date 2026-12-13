<?php

namespace App\Http\Controllers;

use App\Models\PergerakanStok;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\TransaksiPenjualan;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TransaksiPenjualanController extends Controller
{
    private const MAX_DECIMAL_14_2_CENTS = 99_999_999_999_999;

    public function index()
    {
        $transaksis = TransaksiPenjualan::with('produk')
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->get();

        $pesananDibayar = Pesanan::query()->where('status', 'dibayar');
        $omzetQuery = TransaksiPenjualan::query()
            ->select('total_harga')
            ->unionAll((clone $pesananDibayar)->select('total_harga'));
        $totalOmzet = DB::query()
            ->fromSub($omzetQuery, 'penjualan')
            ->sum('total_harga');
        $jumlahTransaksi = TransaksiPenjualan::count()
            + (clone $pesananDibayar)->count();

        $pesanansPelanggan = Pesanan::with(['pelanggan', 'items'])
            ->whereIn('status', ['menunggu_pembayaran', 'dibatalkan', 'dibayar'])
            ->orderByDesc('created_at')
            ->get();

        return view('transaksi.index', compact(
            'transaksis',
            'totalOmzet',
            'jumlahTransaksi',
            'pesanansPelanggan'
        ));
    }

    public function karyawanIndex()
    {
        $user = Auth::user();
        abort_unless(Auth::check() && $user instanceof User && $user->isKaryawanToko(), 403);

        $transaksis = TransaksiPenjualan::with('produk')
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->get();

        $pesananDibayar = Pesanan::query()->where('status', 'dibayar');
        $omzetQuery = TransaksiPenjualan::query()
            ->select('total_harga')
            ->unionAll((clone $pesananDibayar)->select('total_harga'));
        $totalOmzet = DB::query()
            ->fromSub($omzetQuery, 'penjualan')
            ->sum('total_harga');
        $jumlahTransaksi = TransaksiPenjualan::count()
            + (clone $pesananDibayar)->count();
        $pesanansPelanggan = Pesanan::query()
            ->with(['pelanggan:id,name', 'items'])
            ->whereIn('status', ['menunggu_pembayaran', 'dibatalkan', 'dibayar'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('karyawan.transaksi.index', compact(
            'transaksis',
            'totalOmzet',
            'jumlahTransaksi',
            'pesanansPelanggan',
        ));
    }

    public function create()
    {
        $produks = Produk::where('stok', '>', 0)
            ->orderBy('nama_produk')
            ->get();

        return view('transaksi.create', compact('produks'));
    }

    public function karyawanCreate()
    {
        $user = Auth::user();
        abort_unless(Auth::check() && $user instanceof User && $user->isKaryawanToko(), 403);

        $produks = Produk::where('stok', '>', 0)
            ->orderBy('nama_produk')
            ->get();

        return view('karyawan.transaksi.create', compact('produks'));
    }

    public function store(Request $request)
    {
        return $this->saveTransaction($request, 'transaksi.index');
    }

    public function karyawanStore(Request $request)
    {
        $user = Auth::user();
        abort_unless(Auth::check() && $user instanceof User && $user->isKaryawanToko(), 403);

        return $this->saveTransaction($request, 'karyawan.transaksi.index');
    }

    public function cetak(TransaksiPenjualan $transaksi): View
    {
        return $this->receipt($transaksi);
    }

    public function karyawanCetak(TransaksiPenjualan $transaksi): View
    {
        $user = Auth::user();
        abort_unless(Auth::check() && $user instanceof User && $user->isKaryawanToko(), 403);

        return $this->receipt($transaksi);
    }

    private function receipt(TransaksiPenjualan $transaksi): View
    {
        return view('transaksi.cetak', [
            'transaksi' => $transaksi->load('produk'),
        ]);
    }

    private function saveTransaction(Request $request, string $redirectRoute)
    {
        $validated = $request->validate([
            'produk_id' => 'required|integer|exists:produk,id',
            'nama_pelanggan' => 'nullable|string|max:150',
            'jumlah' => 'required|integer|min:1|max:4294967295',
            'uang_dibayar' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|in:Tunai,Transfer,QRIS',
        ]);

        $uangDibayarCents = $this->amountToCents($validated['uang_dibayar']);

        if ($uangDibayarCents === null) {
            throw ValidationException::withMessages([
                'uang_dibayar' => 'Nominal pembayaran harus berupa angka desimal yang valid dan tidak melebihi Rp999.999.999.999,99.',
            ]);
        }

        DB::transaction(function () use ($validated, $uangDibayarCents) {
            $produk = Produk::whereKey($validated['produk_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $jumlah = (int) $validated['jumlah'];

            if ($jumlah > $produk->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok tidak mencukupi. Stok saat ini: '
                        .$produk->stok.' kemasan.',
                ]);
            }

            $hargaSatuanCents = $this->amountToCents($produk->harga);

            if (
                $hargaSatuanCents === null
                || ($hargaSatuanCents > 0
                    && $jumlah > intdiv(self::MAX_DECIMAL_14_2_CENTS, $hargaSatuanCents))
            ) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Total transaksi melebihi batas maksimum Rp999.999.999.999,99.',
                ]);
            }

            $totalHargaCents = $hargaSatuanCents * $jumlah;
            $stokSebelum = (int) $produk->stok;

            if ($uangDibayarCents < $totalHargaCents) {
                throw ValidationException::withMessages([
                    'uang_dibayar' => 'Uang pembayaran kurang dari total transaksi Rp'
                        .number_format($totalHargaCents / 100, 0, ',', '.').'.',
                ]);
            }

            $kodeTransaksi = 'BR-'.now()->format('YmdHis')
                .'-'.strtoupper(Str::random(5));

            $produk->decrement('stok', $jumlah);

            $transaksi = TransaksiPenjualan::create([
                'kode_transaksi' => $kodeTransaksi,
                'produk_id' => $produk->id,
                'nama_pelanggan' => $validated['nama_pelanggan'] ?? null,
                'jumlah' => $jumlah,
                'harga_satuan' => $produk->harga,
                'total_harga' => $this->centsToDecimal($totalHargaCents),
                'uang_dibayar' => $this->centsToDecimal($uangDibayarCents),
                'kembalian' => $this->centsToDecimal($uangDibayarCents - $totalHargaCents),
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'tanggal_transaksi' => now(),
            ]);

            PergerakanStok::create([
                'produk_id' => $produk->id,
                'user_id' => Auth::id(),
                'jenis' => PergerakanStok::TYPE_CASHIER_SALE,
                'jumlah' => $jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSebelum - $jumlah,
                'referensi_tipe' => 'transaksi_penjualan',
                'referensi_id' => $transaksi->id,
                'keterangan' => 'Penjualan kasir '.$transaksi->kode_transaksi.'.',
            ]);
        });

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Transaksi berhasil disimpan dan stok produk telah diperbarui.');
    }

    private function amountToCents(mixed $amount): ?int
    {
        if (! is_string($amount) && ! is_int($amount) && ! is_float($amount)) {
            return null;
        }

        $amount = trim((string) $amount);

        if (! preg_match('/^(?:\d+(?:\.\d*)?|\.\d+)$/D', $amount)) {
            return null;
        }

        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');
        $whole = ltrim($whole, '0') ?: '0';

        if (strlen($whole) > 12) {
            return null;
        }

        $cents = ((int) $whole * 100)
            + (int) str_pad(substr($fraction, 0, 2), 2, '0');

        if (($fraction[2] ?? '0') >= '5') {
            $cents++;
        }

        return $cents <= self::MAX_DECIMAL_14_2_CENTS ? $cents : null;
    }

    private function centsToDecimal(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad(
            (string) ($cents % 100),
            2,
            '0',
            STR_PAD_LEFT,
        );
    }
}
