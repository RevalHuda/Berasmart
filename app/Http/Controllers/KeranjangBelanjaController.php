<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class KeranjangBelanjaController extends Controller
{
    public function index(Request $request)
    {
        $cart = $this->cart($request);
        $products = Produk::whereIn('id', array_keys($cart['items']))
            ->get()
            ->keyBy('id');
        $items = [];
        $total = 0;

        foreach ($cart['items'] as $productId => $quantity) {
            $product = $products->get($productId);
            $subtotal = $product === null
                ? 0
                : round((float) $product->harga * $quantity, 2);
            $total += $subtotal;
            $items[] = [
                'product' => $product,
                'product_id' => $productId,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];
        }

        return view('keranjang.index', compact('items', 'total'));
    }

    public function store(Request $request, Produk $produk)
    {
        $quantity = $this->resolveQuantity($request, $produk);

        if ($produk->stok < 1) {
            throw ValidationException::withMessages([
                'produk' => 'Produk tersebut sedang kehabisan stok.',
            ]);
        }

        $cart = $this->cart($request);
        $productId = (string) $produk->id;
        $totalQuantity = ($cart['items'][$productId] ?? 0) + $quantity;

        if ($totalQuantity > $produk->stok) {
            throw ValidationException::withMessages([
                'jumlah' => 'Jumlah yang dipilih melebihi stok tersedia ('.$produk->stok.' kemasan).',
            ]);
        }

        $cart['items'][$productId] = $totalQuantity;
        $cart['checkout_key'] = (string) Str::uuid();
        $request->session()->put('cart', $cart);

        return redirect()->route('keranjang.index')
            ->with('success', $produk->nama_produk.' berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
        ], [
            'jumlah.required' => 'Jumlah kemasan wajib diisi.',
            'jumlah.integer' => 'Jumlah pembelian harus berupa bilangan bulat.',
            'jumlah.min' => 'Jumlah pembelian minimal 1 kemasan.',
        ]);
        $cart = $this->cart($request);
        $productId = (string) $produk->id;

        if (! array_key_exists($productId, $cart['items'])) {
            return redirect()->route('keranjang.index')
                ->withErrors(['cart' => 'Produk tidak ditemukan di keranjang Anda.']);
        }

        if ($produk->stok < 1 || $validated['jumlah'] > $produk->stok) {
            throw ValidationException::withMessages([
                'jumlah' => 'Jumlah yang dipilih melebihi stok tersedia ('.$produk->stok.' kemasan).',
            ]);
        }

        $cart['items'][$productId] = (int) $validated['jumlah'];
        $cart['checkout_key'] = (string) Str::uuid();
        $request->session()->put('cart', $cart);

        return redirect()->route('keranjang.index')
            ->with('success', 'Jumlah produk di keranjang berhasil diperbarui.');
    }

    public function destroy(Request $request, int $productId)
    {
        $cart = $this->cart($request);
        unset($cart['items'][(string) $productId]);
        $cart['checkout_key'] = (string) Str::uuid();
        $request->session()->put('cart', $cart);

        return redirect()->route('keranjang.index')
            ->with('success', 'Produk dihapus dari keranjang.');
    }

    private function resolveQuantity(Request $request, Produk $produk): int
    {
        if ($request->has('jumlah')) {
            $validated = $request->validate([
                'jumlah' => ['required', 'integer', 'min:1'],
            ], [
                'jumlah.required' => 'Jumlah kemasan wajib diisi.',
                'jumlah.integer' => 'Jumlah pembelian harus berupa bilangan bulat.',
                'jumlah.min' => 'Jumlah pembelian minimal 1 kemasan.',
            ]);

            return (int) $validated['jumlah'];
        }

        if ($request->has('jumlah_kg')) {
            $validated = $request->validate([
                'jumlah_kg' => ['required', 'numeric', 'min:0.01'],
            ], [
                'jumlah_kg.required' => 'Jumlah pembelian dalam kilogram wajib diisi.',
                'jumlah_kg.numeric' => 'Jumlah pembelian dalam kilogram harus berupa angka.',
                'jumlah_kg.min' => 'Jumlah pembelian minimal 0.01 kg.',
            ]);

            $beratPerKemasan = (int) $produk->berat_kg;

            if ($beratPerKemasan < 1) {
                throw ValidationException::withMessages([
                    'jumlah_kg' => 'Format berat produk tidak valid untuk proses pembelian.',
                ]);
            }

            $jumlahKg = (float) $validated['jumlah_kg'];
            $minimumKg = (float) $beratPerKemasan;

            if ($jumlahKg < $minimumKg) {
                throw ValidationException::withMessages([
                    'jumlah_kg' => 'Minimal pembelian produk ini adalah '.$beratPerKemasan.' kg.',
                ]);
            }

            $packages = (int) ceil($jumlahKg / $beratPerKemasan);

            if ($packages < 1) {
                throw ValidationException::withMessages([
                    'jumlah_kg' => 'Jumlah pembelian tidak valid.',
                ]);
            }

            return $packages;
        }

        $request->validate([
            'jumlah' => ['required'],
            'jumlah_kg' => ['required'],
        ], [
            'jumlah.required' => 'Jumlah pembelian wajib diisi.',
            'jumlah_kg.required' => 'Jumlah pembelian wajib diisi.',
        ]);

        return 1;
    }

    private function cart(Request $request): array
    {
        $cart = $request->session()->get('cart');

        if (! is_array($cart) || ($cart['user_id'] ?? null) !== Auth::id()) {
            $request->session()->forget(['success', 'errors']);

            $cart = [
                'user_id' => Auth::id(),
                'checkout_key' => (string) Str::uuid(),
                'items' => [],
            ];
            $request->session()->put('cart', $cart);
        }

        return [
            'user_id' => Auth::id(),
            'checkout_key' => $cart['checkout_key'] ?? (string) Str::uuid(),
            'items' => is_array($cart['items'] ?? null) ? $cart['items'] : [],
        ];
    }
}
