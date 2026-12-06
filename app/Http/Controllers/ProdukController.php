<?php

namespace App\Http\Controllers;

use App\Models\PergerakanStok;
use App\Models\Produk;
use App\Models\StokMasuk;
use App\Models\TransaksiPenjualan;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $produks = Produk::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $whereQuery) use ($search): void {
                    $whereQuery->where('nama_produk', 'like', '%'.$search.'%')
                        ->orWhere('jenis_beras', 'like', '%'.$search.'%')
                        ->orWhere('kualitas', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('nama_produk', 'asc')
            ->paginate(10)
            ->appends(['search' => $search]);

        return view('produk.index', compact('produks', 'search'));
    }

    public function karyawanIndex(Request $request)
    {
        $user = Auth::user();
        abort_unless(Auth::check() && $user instanceof User && $user->isKaryawanToko(), 403);

        $search = trim((string) $request->query('search', ''));

        $produks = Produk::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $whereQuery) use ($search): void {
                    $whereQuery->where('nama_produk', 'like', '%'.$search.'%')
                        ->orWhere('jenis_beras', 'like', '%'.$search.'%')
                        ->orWhere('kualitas', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('nama_produk', 'asc')
            ->paginate(10)
            ->appends(['search' => $search]);

        return view('karyawan.produk.index', compact('produks', 'search'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function karyawanCreate()
    {
        $user = Auth::user();
        abort_unless(Auth::check() && $user instanceof User && $user->isKaryawanToko(), 403);

        return view('karyawan.produk.create');
    }

    public function store(Request $request)
    {
        return $this->saveProduct($request, 'produk.index');
    }

    public function karyawanStore(Request $request)
    {
        $user = Auth::user();
        abort_unless(Auth::check() && $user instanceof User && $user->isKaryawanToko(), 403);

        return $this->saveProduct($request, 'karyawan.produk.index');
    }

    private function saveProduct(Request $request, string $redirectRoute)
    {
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'jenis_beras' => ['required', 'string', 'max:100'],
            'kualitas' => ['nullable', 'string', 'max:100'],
            'berat_kg' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'harga' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'stok' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $gambar = $validated['gambar'] ?? null;
        unset($validated['gambar']);
        $gambarPath = $this->storeProductImage($gambar);

        try {
            DB::transaction(function () use ($validated, $gambarPath): void {
                $produk = Produk::create([
                    ...$validated,
                    'gambar' => $gambarPath,
                ]);
                $stokAwal = (int) $produk->stok;

                if ($stokAwal > 0) {
                    PergerakanStok::create([
                        'produk_id' => $produk->id,
                        'user_id' => Auth::id(),
                        'jenis' => PergerakanStok::TYPE_INITIAL,
                        'jumlah' => $stokAwal,
                        'stok_sebelum' => 0,
                        'stok_sesudah' => $stokAwal,
                        'referensi_tipe' => 'produk',
                        'referensi_id' => $produk->id,
                        'keterangan' => 'Stok awal saat produk dibuat.',
                    ]);
                }
            });
        } catch (Throwable $exception) {
            if ($gambarPath !== null) {
                $this->deleteImageFile($gambarPath);
            }

            throw $exception;
        }

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Produk beras berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        return view('produk.edit', compact('produk'));
    }

    public function karyawanEdit(Produk $produk)
    {
        $user = Auth::user();
        abort_unless(Auth::check() && $user instanceof User && $user->isKaryawanToko(), 403);

        return view('karyawan.produk.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        return $this->saveProductUpdate($request, $produk, 'produk.index');
    }

    public function karyawanUpdate(Request $request, Produk $produk)
    {
        $user = Auth::user();
        abort_unless(Auth::check() && $user instanceof User && $user->isKaryawanToko(), 403);

        return $this->saveProductUpdate($request, $produk, 'karyawan.produk.index');
    }

    private function saveProductUpdate(Request $request, Produk $produk, string $redirectRoute)
    {
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'jenis_beras' => ['required', 'string', 'max:100'],
            'kualitas' => ['nullable', 'string', 'max:100'],
            'berat_kg' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'harga' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'stok' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'deskripsi' => ['nullable', 'string'],
            'keterangan_penyesuaian' => ['nullable', 'string', 'max:1000'],
            'gambar' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $gambar = $validated['gambar'] ?? null;
        unset($validated['gambar']);
        $gambarPath = $this->storeProductImage($gambar);

        try {
            $gambarLama = DB::transaction(function () use ($produk, $validated, $gambarPath): ?string {
                $lockedProduct = Produk::whereKey($produk->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();
                $stokSebelum = (int) $lockedProduct->stok;
                $stokSesudah = (int) $validated['stok'];
                $keterangan = trim((string) ($validated['keterangan_penyesuaian'] ?? ''));
                $gambarLama = $lockedProduct->gambar;

                if ($stokSebelum !== $stokSesudah && $keterangan === '') {
                    throw ValidationException::withMessages([
                        'keterangan_penyesuaian' => 'Keterangan wajib diisi jika stok diubah.',
                    ]);
                }

                unset($validated['keterangan_penyesuaian']);

                if ($gambarPath !== null) {
                    $validated['gambar'] = $gambarPath;
                }

                $lockedProduct->update($validated);

                if ($stokSebelum !== $stokSesudah) {
                    PergerakanStok::create([
                        'produk_id' => $lockedProduct->id,
                        'user_id' => Auth::id(),
                        'jenis' => PergerakanStok::TYPE_ADJUSTMENT,
                        'jumlah' => abs($stokSesudah - $stokSebelum),
                        'stok_sebelum' => $stokSebelum,
                        'stok_sesudah' => $stokSesudah,
                        'referensi_tipe' => 'penyesuaian_produk',
                        'referensi_id' => $lockedProduct->id,
                        'keterangan' => $keterangan,
                    ]);
                }

                return $gambarLama;
            });
        } catch (Throwable $exception) {
            if ($gambarPath !== null) {
                $this->deleteImageFile($gambarPath);
            }

            throw $exception;
        }

        if ($gambarPath !== null && $gambarLama !== $gambarPath) {
            $this->deleteImageIfUnused($gambarLama);
        }

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        return $this->deleteProduct($produk, 'produk.index');
    }

    public function karyawanDestroy(Produk $produk)
    {
        $user = Auth::user();
        abort_unless(Auth::check() && $user instanceof User && $user->isKaryawanToko(), 403);

        return $this->deleteProduct($produk, 'karyawan.produk.index');
    }

    private function deleteProduct(Produk $produk, string $redirectRoute)
    {
        $deletionResult = DB::transaction(function () use ($produk): array {
            $lockedProduct = Produk::whereKey($produk->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $hasPendingOrder = $lockedProduct->pesananItems()
                ->whereHas('pesanan', fn (Builder $query) => $query->where('status', 'menunggu_pembayaran'))
                ->exists();

            if ($hasPendingOrder) {
                return ['status' => 'pending_order', 'gambar' => null];
            }

            $hasHistory = StokMasuk::where('produk_id', $lockedProduct->id)->exists()
                || TransaksiPenjualan::where('produk_id', $lockedProduct->id)->exists()
                || $lockedProduct->pergerakanStoks()->exists();

            if ($hasHistory) {
                return ['status' => 'history', 'gambar' => null];
            }

            $gambar = $lockedProduct->gambar;
            $lockedProduct->delete();

            return ['status' => 'deleted', 'gambar' => $gambar];
        });

        if ($deletionResult['status'] === 'pending_order') {
            return redirect()
                ->route($redirectRoute)
                ->withErrors([
                    'produk' => 'Produk tidak dapat dihapus karena masih dirujuk pesanan yang menunggu pembayaran.',
                ]);
        }

        if ($deletionResult['status'] === 'history') {
            return redirect()
                ->route($redirectRoute)
                ->withErrors([
                    'produk' => 'Produk tidak dapat dihapus karena memiliki riwayat pergerakan stok, stok masuk, atau transaksi penjualan.',
                ]);
        }

        if ($deletionResult['gambar'] !== null) {
            $this->deleteImageIfUnused($deletionResult['gambar']);
        }

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function storeProductImage(?UploadedFile $gambar): ?string
    {
        if ($gambar === null) {
            return null;
        }

        $path = $gambar->store('produk', 'public');

        if ($path === false) {
            throw new RuntimeException('Foto produk gagal disimpan.');
        }

        return $path;
    }

    private function deleteImageIfUnused(?string $path): void
    {
        if ($path === null || Produk::where('gambar', $path)->exists()) {
            return;
        }

        $this->deleteImageFile($path);
    }

    private function deleteImageFile(string $path): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('Foto produk tidak dapat dihapus dari penyimpanan.');
        }
    }
}
