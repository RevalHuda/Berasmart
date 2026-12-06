<?php

namespace App\Http\Controllers;

use App\Models\PergerakanStok;
use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use App\Models\User;
use App\Notifications\PesananBaruNotification;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class CheckoutController extends Controller
{
    private const MAX_ORDER_TOTAL_CENTS = 99_999_999_999_999;

    private const STORE_LATITUDE = -7.7613138;

    private const STORE_LONGITUDE = 110.4328749;

    public function index(Request $request)
    {
        $cart = $this->cart($request);
        $products = Produk::whereIn('id', array_keys($cart['items']))
            ->get()
            ->keyBy('id');
        $items = [];
        $totalCents = 0;
        $hasInvalidItems = false;

        foreach ($cart['items'] as $productId => $quantity) {
            $product = $products->get($productId);

            if ($product === null) {
                $hasInvalidItems = true;

                continue;
            }

            $priceCents = $this->amountToCents($product->harga);

            if (
                ! is_int($quantity)
                || $quantity < 1
                || $priceCents === null
                || ($priceCents > 0
                    && $quantity > intdiv(self::MAX_ORDER_TOTAL_CENTS, $priceCents))
            ) {
                $hasInvalidItems = true;

                continue;
            }

            if ($product->stok < $quantity) {
                $hasInvalidItems = true;
            }

            $subtotalCents = $priceCents * $quantity;

            if ($subtotalCents > self::MAX_ORDER_TOTAL_CENTS - $totalCents) {
                $hasInvalidItems = true;

                continue;
            }

            $totalCents += $subtotalCents;
            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $this->centsToAmount($subtotalCents),
            ];
        }

        $total = $this->centsToAmount($totalCents);

        return view('checkout.index', compact('items', 'total', 'hasInvalidItems'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'catatan.string' => 'Catatan pesanan harus berupa teks.',
            'catatan.max' => 'Catatan pesanan maksimal 1000 karakter.',
        ]);

        $cart = $this->cart($request);
        $userId = Auth::id();

        if ($cart['items'] === []) {
            $previousOrder = Pesanan::where('user_id', $userId)
                ->where('checkout_key', $cart['checkout_key'])
                ->first();

            if ($previousOrder !== null) {
                return redirect()->route('pesanan.show', $previousOrder);
            }

            throw ValidationException::withMessages([
                'cart' => 'Keranjang belanja Anda masih kosong.',
            ]);
        }

        $validatedLocation = $request->validate([
            'alamat_pengiriman' => ['required', 'string', 'max:2000'],
            'latitude_pengiriman' => ['required', 'numeric', 'between:-90,90'],
            'longitude_pengiriman' => ['required', 'numeric', 'between:-180,180'],
        ], [
            'alamat_pengiriman.required' => 'Alamat atau petunjuk lokasi pengiriman wajib diisi.',
            'alamat_pengiriman.max' => 'Alamat atau petunjuk lokasi maksimal 2000 karakter.',
            'latitude_pengiriman.required' => 'Pilih titik lokasi pengiriman pada peta.',
            'latitude_pengiriman.numeric' => 'Latitude lokasi pengiriman tidak valid.',
            'latitude_pengiriman.between' => 'Latitude lokasi pengiriman harus berada antara -90 dan 90.',
            'longitude_pengiriman.required' => 'Pilih titik lokasi pengiriman pada peta.',
            'longitude_pengiriman.numeric' => 'Longitude lokasi pengiriman tidak valid.',
            'longitude_pengiriman.between' => 'Longitude lokasi pengiriman harus berada antara -180 dan 180.',
        ]);
        $latitude = number_format((float) $validatedLocation['latitude_pengiriman'], 7, '.', '');
        $longitude = number_format((float) $validatedLocation['longitude_pengiriman'], 7, '.', '');
        $deliveryDistanceMeters = $this->routeDistanceMeters($latitude, $longitude);
        $deliveryAddress = trim($validatedLocation['alamat_pengiriman']);

        $checkoutResult = DB::transaction(function () use (
            $cart,
            $userId,
            $validated,
            $deliveryAddress,
            $latitude,
            $longitude,
            $deliveryDistanceMeters,
        ): array {
            User::whereKey($userId)->lockForUpdate()->firstOrFail();

            $existingOrder = Pesanan::where('user_id', $userId)
                ->where('checkout_key', $cart['checkout_key'])
                ->first();

            if ($existingOrder !== null) {
                return ['order' => $existingOrder, 'created' => false];
            }

            $productIds = array_map('intval', array_keys($cart['items']));
            $products = Produk::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($productIds)) {
                throw ValidationException::withMessages([
                    'cart' => 'Salah satu produk di keranjang sudah tidak tersedia. Hapus produk tersebut lalu coba kembali.',
                ]);
            }

            $lines = [];
            $totalCents = 0;
            $totalWeightKg = 0;

            foreach ($cart['items'] as $productId => $quantity) {
                $product = $products->get((int) $productId);

                if (! is_int($quantity) || $quantity < 1) {
                    throw ValidationException::withMessages([
                        'cart' => 'Jumlah produk di keranjang tidak valid. Perbarui keranjang lalu coba kembali.',
                    ]);
                }

                if ($product->stok < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok '.$product->nama_produk.' tidak lagi mencukupi. Perbarui jumlah di keranjang.',
                    ]);
                }

                $productWeightKg = $product->berat_kg;

                if (
                    ! is_int($productWeightKg)
                    || $productWeightKg < 1
                    || $quantity > intdiv(PHP_INT_MAX - $totalWeightKg, $productWeightKg)
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'Berat produk di keranjang tidak valid. Hubungi toko sebelum mencoba kembali.',
                    ]);
                }

                $totalWeightKg += $productWeightKg * $quantity;

                $priceCents = $this->amountToCents($product->harga);

                if (
                    $priceCents === null
                    || ($priceCents > 0
                        && $quantity > intdiv(self::MAX_ORDER_TOTAL_CENTS, $priceCents))
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'Total belanja melebihi batas transaksi yang dapat diproses.',
                    ]);
                }

                $subtotalCents = $priceCents * $quantity;

                if ($subtotalCents > self::MAX_ORDER_TOTAL_CENTS - $totalCents) {
                    throw ValidationException::withMessages([
                        'cart' => 'Total belanja melebihi batas transaksi yang dapat diproses.',
                    ]);
                }

                $totalCents += $subtotalCents;
                $lines[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $product->harga,
                    'subtotal' => $this->centsToAmount($subtotalCents),
                ];
            }

            $minimumWeightKg = $deliveryDistanceMeters <= 10_000 ? 25 : 100;

            if ($totalWeightKg < $minimumWeightKg) {
                throw ValidationException::withMessages([
                    'cart' => 'Jarak rute pengiriman '.number_format($deliveryDistanceMeters, 2, ',', '.')
                        .' meter; berat keranjang Anda '.$totalWeightKg
                        .' kg, sedangkan minimal pembelian untuk jarak ini adalah '
                        .$minimumWeightKg.' kg.',
                ]);
            }

            $order = Pesanan::create([
                'user_id' => $userId,
                'kode_pesanan' => 'ORD-'.now()->format('YmdHis').'-'.strtoupper(Str::random(6)),
                'checkout_key' => $cart['checkout_key'],
                'total_harga' => $this->centsToAmount($totalCents),
                'status' => 'menunggu_pembayaran',
                'catatan' => $validated['catatan'] ?? null,
                'alamat_pengiriman' => $deliveryAddress,
                'latitude_pengiriman' => $latitude,
                'longitude_pengiriman' => $longitude,
                'jarak_pengiriman_meter' => $deliveryDistanceMeters,
            ]);

            foreach ($lines as $line) {
                /** @var Produk $product */
                $product = $line['product'];

                $item = PesananItem::create([
                    'pesanan_id' => $order->id,
                    'produk_id' => $product->id,
                    'nama_produk' => $product->nama_produk,
                    'berat_kg' => $product->berat_kg,
                    'jumlah' => $line['quantity'],
                    'harga_satuan' => $line['price'],
                    'subtotal' => $line['subtotal'],
                ]);

                $stokSebelum = (int) $product->stok;
                $product->decrement('stok', $line['quantity']);

                PergerakanStok::create([
                    'produk_id' => $product->id,
                    'user_id' => $userId,
                    'jenis' => PergerakanStok::TYPE_CHECKOUT,
                    'jumlah' => $line['quantity'],
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSebelum - $line['quantity'],
                    'referensi_tipe' => 'pesanan_item',
                    'referensi_id' => $item->id,
                    'keterangan' => 'Checkout pesanan '.$order->kode_pesanan.'.',
                ]);
            }

            return ['order' => $order, 'created' => true];
        });
        $order = $checkoutResult['order'];

        if ($checkoutResult['created']) {
            $this->notifyInternalUsers($order);
        }

        $request->session()->put('cart', [
            'user_id' => $userId,
            'checkout_key' => $cart['checkout_key'],
            'items' => [],
        ]);

        return redirect()->route('pesanan.show', $order);
    }

    private function notifyInternalUsers(Pesanan $pesanan): void
    {
        try {
            $pesanan->loadMissing('pelanggan:id,name');
            $recipients = User::query()
                ->whereIn('role', [
                    User::ROLE_OWNER,
                    User::ROLE_ADMIN_LEGACY,
                    User::ROLE_KARYAWAN_TOKO,
                ])
                ->orderBy('id')
                ->get();
        } catch (Throwable $exception) {
            Log::error('Failed to prepare new-order notifications.', [
                'pesanan_id' => $pesanan->id,
                'exception' => $exception,
            ]);

            return;
        }

        foreach ($recipients as $recipient) {
            try {
                $recipient->notify(new PesananBaruNotification($pesanan));
            } catch (Throwable $exception) {
                Log::error('Failed to store a new-order notification.', [
                    'pesanan_id' => $pesanan->id,
                    'user_id' => $recipient->id,
                    'exception' => $exception,
                ]);
            }
        }
    }

    private function routeDistanceMeters(string $latitude, string $longitude): float
    {
        $storeLatitude = number_format(self::STORE_LATITUDE, 7, '.', '');
        $storeLongitude = number_format(self::STORE_LONGITUDE, 7, '.', '');
        $url = 'https://router.project-osrm.org/route/v1/driving/'
            .$storeLongitude.','.$storeLatitude.';'
            .$longitude.','.$latitude
            .'?overview=false&steps=false';

        try {
            $response = Http::connectTimeout(3)
                ->timeout(8)
                ->get($url)
                ->throw();
        } catch (ConnectionException) {
            throw ValidationException::withMessages([
                'alamat_pengiriman' => 'Layanan peta rute sedang tidak dapat dihubungi atau mengalami timeout. Silakan coba lagi.',
            ]);
        } catch (RequestException) {
            throw ValidationException::withMessages([
                'alamat_pengiriman' => 'Layanan peta rute sedang bermasalah. Silakan coba lagi beberapa saat.',
            ]);
        }

        $route = $response->json('routes.0');
        $distance = is_array($route) ? ($route['distance'] ?? null) : null;

        if (
            $response->json('code') !== 'Ok'
            || (! is_int($distance) && ! is_float($distance))
            || ! is_finite((float) $distance)
            || $distance < 0
        ) {
            throw ValidationException::withMessages([
                'alamat_pengiriman' => 'Rute pengiriman tidak ditemukan atau layanan peta memberikan data yang tidak valid. Periksa titik lokasi Anda.',
            ]);
        }

        return (float) $distance;
    }

    private function cart(Request $request): array
    {
        $cart = $request->session()->get('cart');

        if (! is_array($cart) || ($cart['user_id'] ?? null) !== Auth::id()) {
            return [
                'user_id' => Auth::id(),
                'checkout_key' => (string) Str::uuid(),
                'items' => [],
            ];
        }

        return [
            'user_id' => Auth::id(),
            'checkout_key' => $cart['checkout_key'] ?? (string) Str::uuid(),
            'items' => is_array($cart['items'] ?? null) ? $cart['items'] : [],
        ];
    }

    private function amountToCents(mixed $amount): ?int
    {
        if (! is_string($amount) && ! is_int($amount)) {
            return null;
        }

        $amount = trim((string) $amount);

        if (! preg_match('/^\d+(?:\.\d{1,2})?$/D', $amount)) {
            return null;
        }

        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');
        $whole = ltrim($whole, '0') ?: '0';

        if (strlen($whole) > 12) {
            return null;
        }

        $cents = ((int) $whole * 100)
            + (int) str_pad($fraction, 2, '0');

        return $cents <= self::MAX_ORDER_TOTAL_CENTS ? $cents : null;
    }

    private function centsToAmount(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad(
            (string) ($cents % 100),
            2,
            '0',
            STR_PAD_LEFT,
        );
    }
}
