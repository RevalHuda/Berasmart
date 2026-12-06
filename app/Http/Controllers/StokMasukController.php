<?php

namespace App\Http\Controllers;

use App\Models\PergerakanStok;
use App\Models\Produk;
use App\Models\StokMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StokMasukController extends Controller
{
    public function index()
    {
        $stokMasuks = StokMasuk::with('produk')
            ->orderByDesc('tanggal_masuk')
            ->orderByDesc('id')
            ->get();

        return view('stok-masuk.index', compact('stokMasuks'));
    }

    public function karyawanIndex()
    {
        abort_unless(Auth::check() && Auth::user()->isKaryawanToko(), 403);

        $stokMasuks = StokMasuk::with('produk')
            ->orderByDesc('tanggal_masuk')
            ->orderByDesc('id')
            ->get();

        return view('karyawan.stok-masuk.index', compact('stokMasuks'));
    }

    public function create()
    {
        $produks = Produk::orderBy('nama_produk')->get();

        return view('stok-masuk.create', compact('produks'));
    }

    public function karyawanCreate()
    {
        abort_unless(Auth::check() && Auth::user()->isKaryawanToko(), 403);

        $produks = Produk::orderBy('nama_produk')->get();

        return view('karyawan.stok-masuk.create', compact('produks'));
    }

    public function store(Request $request)
    {
        return $this->saveStockIn($request, 'stok-masuk.index');
    }

    public function karyawanStore(Request $request)
    {
        abort_unless(Auth::check() && Auth::user()->isKaryawanToko(), 403);

        return $this->saveStockIn($request, 'karyawan.stok-masuk.index');
    }

    private function saveStockIn(Request $request, string $redirectRoute)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'nama_supplier' => 'required|string|max:150',
            'jumlah' => 'required|integer|min:1',
            'harga_beli' => 'nullable|numeric|min:0',
            'tanggal_masuk' => 'required|date',
            'catatan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated): void {
            $produk = Produk::whereKey($validated['produk_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $stokSebelum = (int) $produk->stok;
            $stokBaru = $stokSebelum + (int) $validated['jumlah'];

            if ($stokBaru > 4294967295) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Jumlah stok melebihi batas yang diperbolehkan.',
                ]);
            }

            $stokMasuk = StokMasuk::create($validated);

            $produk->update([
                'stok' => $stokBaru,
            ]);

            $keterangan = 'Barang masuk dari '.$validated['nama_supplier'].'.';

            if (! empty($validated['catatan'])) {
                $keterangan .= ' '.$validated['catatan'];
            }

            PergerakanStok::create([
                'produk_id' => $produk->id,
                'user_id' => Auth::id(),
                'jenis' => PergerakanStok::TYPE_STOCK_IN,
                'jumlah' => (int) $validated['jumlah'],
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokBaru,
                'referensi_tipe' => 'stok_masuk',
                'referensi_id' => $stokMasuk->id,
                'keterangan' => $keterangan,
            ]);
        });

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Stok masuk berhasil dicatat dan stok produk telah diperbarui.');
    }
}
