<?php

namespace App\Http\Controllers;

use App\Models\PergerakanStok;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index(): View
    {
        $pesanans = Auth::user()
            ->pesanans()
            ->latest()
            ->paginate(10);

        return view('pesanan.index', compact('pesanans'));
    }

    public function show(Pesanan $pesanan): View
    {
        abort_unless($pesanan->user_id === Auth::id(), 404);

        $pesanan->load('items');

        return view('checkout.success', compact('pesanan'));
    }

    public function cancel(Pesanan $pesanan)
    {
        try {
            DB::transaction(function () use ($pesanan): void {
                $lockedOrder = Pesanan::whereKey($pesanan->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                abort_unless($lockedOrder->user_id === Auth::id(), 404);

                if ($lockedOrder->status !== 'menunggu_pembayaran') {
                    throw ValidationException::withMessages([
                        'pesanan' => 'Pesanan ini tidak dapat dibatalkan karena statusnya sudah berubah.',
                    ]);
                }

                $items = $lockedOrder->items()
                    ->orderBy('produk_id')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                if ($items->isEmpty()) {
                    throw ValidationException::withMessages([
                        'pesanan' => 'Stok pesanan tidak dapat dipulihkan. Hubungi admin untuk bantuan.',
                    ]);
                }

                $quantitiesByProduct = [];

                foreach ($items as $item) {
                    if ($item->produk_id === null || $item->jumlah < 1) {
                        throw ValidationException::withMessages([
                            'pesanan' => 'Stok pesanan tidak dapat dipulihkan. Hubungi admin untuk bantuan.',
                        ]);
                    }

                    $productId = (int) $item->produk_id;
                    $quantity = (int) $item->jumlah;
                    $currentQuantity = $quantitiesByProduct[$productId] ?? 0;

                    if ($quantity > 4294967295 - $currentQuantity) {
                        throw ValidationException::withMessages([
                            'pesanan' => 'Stok pesanan tidak dapat dipulihkan. Hubungi admin untuk bantuan.',
                        ]);
                    }

                    $quantitiesByProduct[$productId] = $currentQuantity + $quantity;
                }

                $products = Produk::whereIn('id', array_keys($quantitiesByProduct))
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                if ($products->count() !== count($quantitiesByProduct)) {
                    throw ValidationException::withMessages([
                        'pesanan' => 'Stok pesanan tidak dapat dipulihkan. Hubungi admin untuk bantuan.',
                    ]);
                }

                foreach ($quantitiesByProduct as $productId => $quantity) {
                    $product = $products->get($productId);

                    if ($product->stok > 4294967295 - $quantity) {
                        throw ValidationException::withMessages([
                            'pesanan' => 'Stok pesanan tidak dapat dipulihkan. Hubungi admin untuk bantuan.',
                        ]);
                    }
                }

                foreach ($quantitiesByProduct as $productId => $quantity) {
                    $product = $products->get($productId);
                    $stokSebelum = (int) $product->stok;
                    $product->increment('stok', $quantity);

                    PergerakanStok::create([
                        'produk_id' => $product->id,
                        'user_id' => Auth::id(),
                        'jenis' => PergerakanStok::TYPE_ORDER_CANCELLATION,
                        'jumlah' => $quantity,
                        'stok_sebelum' => $stokSebelum,
                        'stok_sesudah' => $stokSebelum + $quantity,
                        'referensi_tipe' => 'pesanan',
                        'referensi_id' => $lockedOrder->id,
                        'keterangan' => 'Pembatalan pesanan '.$lockedOrder->kode_pesanan.'.',
                    ]);
                }

                $lockedOrder->status = 'dibatalkan';
                $lockedOrder->save();
            });
        } catch (QueryException $exception) {
            Log::error('Failed to cancel customer order and restore stock.', [
                'pesanan_id' => $pesanan->getKey(),
                'exception' => $exception,
            ]);

            return redirect()
                ->route('pesanan.show', $pesanan)
                ->with('error', 'Pembatalan gagal diproses. Silakan coba kembali atau hubungi admin.');
        }

        return redirect()
            ->route('pesanan.show', $pesanan)
            ->with('success', 'Pesanan berhasil dibatalkan dan stok telah dikembalikan.');
    }
}
