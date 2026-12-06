<?php

namespace Tests\Feature;

use App\Models\PergerakanStok;
use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PesananControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_sees_only_their_orders_in_newest_first_order(): void
    {
        $customer = $this->pelanggan();
        $otherCustomer = $this->pelanggan();

        $this->travelTo('2026-01-01 10:00:00');
        $olderOrder = $this->pesanan($customer, ['kode_pesanan' => 'ORD-OLDER']);
        $this->travel(1)->days();
        $newerOrder = $this->pesanan($customer, [
            'kode_pesanan' => 'ORD-NEWER',
            'total_harga' => 75000,
        ]);
        $this->pesanan($otherCustomer, ['kode_pesanan' => 'ORD-OTHER']);

        $response = $this->actingAs($customer)
            ->get(route('pesanan.index'))
            ->assertOk()
            ->assertSee('ORD-NEWER')
            ->assertSee('ORD-OLDER')
            ->assertDontSee('ORD-OTHER')
            ->assertSee('Rp 75.000')
            ->assertSee($newerOrder->created_at->format('d/m/Y H:i'))
            ->assertSee('Menunggu Pembayaran')
            ->assertSee('Riwayat Pesanan', false);

        $this->assertSame($newerOrder->id, $response->viewData('pesanans')->first()->id);
        $this->assertNotSame($olderOrder->id, $response->viewData('pesanans')->first()->id);
    }

    public function test_guest_is_redirected_to_customer_login_for_order_history_and_detail(): void
    {
        $customer = $this->pelanggan();
        $order = $this->pesanan($customer);

        $this->get(route('pesanan.index'))
            ->assertRedirect(route('pelanggan.login', ['redirect' => route('pesanan.index')]));

        $this->get(route('pesanan.show', $order))
            ->assertRedirect(route('pelanggan.login', ['redirect' => route('pesanan.show', $order)]));
    }

    public function test_customer_can_open_their_order_detail_with_status_and_note(): void
    {
        $customer = $this->pelanggan();
        $order = $this->pesanan($customer, [
            'catatan' => 'Mohon hubungi sebelum dikirim.',
            'status' => 'menunggu_pembayaran',
        ]);

        $this->actingAs($customer)
            ->get(route('pesanan.show', $order))
            ->assertOk()
            ->assertSee($order->kode_pesanan)
            ->assertSee($order->created_at->format('d/m/Y H:i'))
            ->assertSee('Menunggu Pembayaran')
            ->assertSee('Mohon hubungi sebelum dikirim.')
            ->assertSee('belum tercatat sebagai penjualan lunas');
    }

    public function test_order_detail_displays_saved_delivery_information_and_customer_coordinates_on_openstreetmap(): void
    {
        $customer = $this->pelanggan();
        $order = $this->pesanan($customer, [
            'alamat_pengiriman' => 'Jalan Melati, nomor 8',
            'latitude_pengiriman' => '-7.7680901',
            'longitude_pengiriman' => '110.2918501',
            'jarak_pengiriman_meter' => '18057.40',
        ]);

        $this->actingAs($customer)
            ->get(route('pesanan.show', $order))
            ->assertOk()
            ->assertSee('Informasi Pengiriman')
            ->assertSee('Jalan Melati, nomor 8')
            ->assertSee('18,06 km')
            ->assertSee('-7.7680901, 110.2918501')
            ->assertSee('Lihat Lokasi di OpenStreetMap')
            ->assertSee(
                'https://www.openstreetmap.org/?mlat=-7.7680901&amp;mlon=110.2918501#map=16/-7.7680901/110.2918501',
                false,
            )
            ->assertDontSee('-7.7613138')
            ->assertDontSee('110.4328749');
    }

    public function test_legacy_order_without_delivery_address_or_coordinates_shows_unavailable_message(): void
    {
        $customer = $this->pelanggan();
        $legacyOrder = $this->pesanan($customer);

        $this->actingAs($customer)
            ->get(route('pesanan.show', $legacyOrder))
            ->assertOk()
            ->assertSee('Informasi Pengiriman')
            ->assertSee('Informasi lokasi pengiriman tidak tersedia')
            ->assertDontSee('Lihat Lokasi di OpenStreetMap');
    }

    public function test_order_detail_shows_unavailable_message_when_any_required_location_field_is_null(): void
    {
        $customer = $this->pelanggan();
        $orders = [
            $this->pesanan($customer, [
                'alamat_pengiriman' => null,
                'latitude_pengiriman' => '-7.7000000',
                'longitude_pengiriman' => '110.5000000',
            ]),
            $this->pesanan($customer, [
                'alamat_pengiriman' => 'Jalan Melati, nomor 8',
                'latitude_pengiriman' => null,
                'longitude_pengiriman' => '110.5000000',
            ]),
        ];

        foreach ($orders as $order) {
            $this->actingAs($customer)
                ->get(route('pesanan.show', $order))
                ->assertOk()
                ->assertSee('Informasi lokasi pengiriman tidak tersedia')
                ->assertDontSee('Lihat Lokasi di OpenStreetMap');
        }
    }

    public function test_customer_cannot_open_another_customers_order(): void
    {
        $customer = $this->pelanggan();
        $otherCustomer = $this->pelanggan();
        $otherOrder = $this->pesanan($otherCustomer, ['kode_pesanan' => 'ORD-PRIVATE']);

        $this->actingAs($customer)
            ->get(route('pesanan.show', $otherOrder))
            ->assertNotFound();
    }

    public function test_order_owner_can_cancel_pending_order_and_restore_stock_once(): void
    {
        $customer = $this->pelanggan();
        $product = $this->produk(['stok' => 8]);
        $order = $this->pesanan($customer);
        $this->item($order, [
            'produk_id' => $product->id,
            'jumlah' => 2,
        ]);

        $this->actingAs($customer)
            ->get(route('pesanan.show', $order))
            ->assertOk()
            ->assertSee('Batalkan Pesanan')
            ->assertSee(route('pesanan.cancel', $order), false)
            ->assertSee('name="_token"', false);

        $this->from(route('pesanan.show', $order))
            ->post(route('pesanan.cancel', $order))
            ->assertRedirect(route('pesanan.show', $order))
            ->assertSessionHas('success', 'Pesanan berhasil dibatalkan dan stok telah dikembalikan.');

        $this->assertDatabaseHas('pesanans', [
            'id' => $order->id,
            'status' => 'dibatalkan',
        ]);
        $this->assertSame(10, $product->fresh()->stok);
        $this->assertDatabaseHas('pergerakan_stoks', [
            'produk_id' => $product->id,
            'user_id' => $customer->id,
            'jenis' => PergerakanStok::TYPE_ORDER_CANCELLATION,
            'jumlah' => 2,
            'stok_sebelum' => 8,
            'stok_sesudah' => 10,
            'referensi_tipe' => 'pesanan',
            'referensi_id' => $order->id,
        ]);
        $this->assertSame(1, PergerakanStok::where('jenis', PergerakanStok::TYPE_ORDER_CANCELLATION)
            ->where('referensi_id', $order->id)
            ->count());

        $this->get(route('pesanan.show', $order))
            ->assertOk()
            ->assertSee('Dibatalkan')
            ->assertSee('Pesanan ini telah dibatalkan dan stok telah dikembalikan.')
            ->assertDontSee('Batalkan Pesanan');

        $this->get(route('pesanan.index'))
            ->assertOk()
            ->assertSee('Dibatalkan');
    }

    public function test_repeated_order_cancellation_does_not_restore_stock_again(): void
    {
        $customer = $this->pelanggan();
        $product = $this->produk(['stok' => 8]);
        $order = $this->pesanan($customer);
        $this->item($order, [
            'produk_id' => $product->id,
            'jumlah' => 2,
        ]);

        $this->actingAs($customer)
            ->post(route('pesanan.cancel', $order))
            ->assertRedirect(route('pesanan.show', $order));

        $this->from(route('pesanan.show', $order))
            ->post(route('pesanan.cancel', $order))
            ->assertRedirect(route('pesanan.show', $order))
            ->assertSessionHasErrors('pesanan');

        $this->assertSame(10, $product->fresh()->stok);
        $this->assertSame(1, PergerakanStok::where('jenis', PergerakanStok::TYPE_ORDER_CANCELLATION)
            ->where('referensi_id', $order->id)
            ->count());
        $this->assertDatabaseHas('pesanans', [
            'id' => $order->id,
            'status' => 'dibatalkan',
        ]);
    }

    public function test_customer_cannot_cancel_another_customers_order(): void
    {
        $customer = $this->pelanggan();
        $orderOwner = $this->pelanggan();
        $product = $this->produk(['stok' => 8]);
        $order = $this->pesanan($orderOwner);
        $this->item($order, [
            'produk_id' => $product->id,
            'jumlah' => 2,
        ]);

        $this->actingAs($customer)
            ->post(route('pesanan.cancel', $order))
            ->assertNotFound();

        $this->assertSame(8, $product->fresh()->stok);
        $this->assertDatabaseCount('pergerakan_stoks', 0);
        $this->assertDatabaseHas('pesanans', [
            'id' => $order->id,
            'status' => 'menunggu_pembayaran',
        ]);
    }

    public function test_order_with_non_pending_status_cannot_restore_stock(): void
    {
        $customer = $this->pelanggan();
        $product = $this->produk(['stok' => 8]);
        $order = $this->pesanan($customer, ['status' => 'selesai']);
        $this->item($order, [
            'produk_id' => $product->id,
            'jumlah' => 2,
        ]);

        $this->actingAs($customer)
            ->from(route('pesanan.show', $order))
            ->post(route('pesanan.cancel', $order))
            ->assertRedirect(route('pesanan.show', $order))
            ->assertSessionHasErrors('pesanan');

        $this->assertSame(8, $product->fresh()->stok);
        $this->assertDatabaseCount('pergerakan_stoks', 0);
        $this->assertDatabaseHas('pesanans', [
            'id' => $order->id,
            'status' => 'selesai',
        ]);
    }

    public function test_invalid_order_item_rolls_back_stock_restoration_and_status_change(): void
    {
        $customer = $this->pelanggan();
        $product = $this->produk(['stok' => 8]);
        $order = $this->pesanan($customer);
        $this->item($order, [
            'produk_id' => $product->id,
            'jumlah' => 2,
        ]);
        $this->item($order, [
            'produk_id' => null,
            'jumlah' => 1,
        ]);

        $this->actingAs($customer)
            ->from(route('pesanan.show', $order))
            ->post(route('pesanan.cancel', $order))
            ->assertRedirect(route('pesanan.show', $order))
            ->assertSessionHasErrors('pesanan');

        $this->assertSame(8, $product->fresh()->stok);
        $this->assertDatabaseCount('pergerakan_stoks', 0);
        $this->assertDatabaseHas('pesanans', [
            'id' => $order->id,
            'status' => 'menunggu_pembayaran',
        ]);
    }

    public function test_stock_overflow_prevents_cancellation_without_partial_changes(): void
    {
        $customer = $this->pelanggan();
        $product = $this->produk(['stok' => 4294967294]);
        $order = $this->pesanan($customer);
        $this->item($order, [
            'produk_id' => $product->id,
            'jumlah' => 2,
        ]);

        $this->actingAs($customer)
            ->from(route('pesanan.show', $order))
            ->post(route('pesanan.cancel', $order))
            ->assertRedirect(route('pesanan.show', $order))
            ->assertSessionHasErrors('pesanan');

        $this->assertSame(4294967294, $product->fresh()->stok);
        $this->assertDatabaseCount('pergerakan_stoks', 0);
        $this->assertDatabaseHas('pesanans', [
            'id' => $order->id,
            'status' => 'menunggu_pembayaran',
        ]);
    }

    public function test_guest_and_admin_cannot_cancel_customer_orders(): void
    {
        $customer = $this->pelanggan();
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->pesanan($customer);

        $this->post(route('pesanan.cancel', $order))
            ->assertRedirect(route('pelanggan.login', ['redirect' => route('pesanan.cancel', $order)]));

        $this->actingAs($admin)
            ->post(route('pesanan.cancel', $order))
            ->assertRedirect(route('owner.dashboard'));

        $this->assertDatabaseHas('pesanans', [
            'id' => $order->id,
            'status' => 'menunggu_pembayaran',
        ]);
    }

    public function test_missing_order_returns_not_found(): void
    {
        $customer = $this->pelanggan();

        $this->actingAs($customer)
            ->get(route('pesanan.show', 999999))
            ->assertNotFound();
    }

    public function test_empty_order_history_shows_catalog_link(): void
    {
        $customer = $this->pelanggan();

        $this->actingAs($customer)
            ->get(route('pesanan.index'))
            ->assertOk()
            ->assertSee('Anda belum memiliki pesanan.')
            ->assertSee(route('katalog.index'), false)
            ->assertSee('Kembali ke Dashboard')
            ->assertSee(route('pelanggan.dashboard'), false);
    }

    public function test_customer_dashboard_links_to_order_history(): void
    {
        $customer = $this->pelanggan();

        $this->actingAs($customer)
            ->get(route('pelanggan.dashboard'))
            ->assertOk()
            ->assertSee('Riwayat Pesanan')
            ->assertSee(route('pesanan.index'), false);
    }

    public function test_order_without_items_displays_an_empty_item_state(): void
    {
        $customer = $this->pelanggan();
        $order = $this->pesanan($customer);

        $this->actingAs($customer)
            ->get(route('pesanan.show', $order))
            ->assertOk()
            ->assertSee('Belum ada item pada pesanan ini.')
            ->assertSee('Rp 0');
    }

    public function test_order_detail_uses_product_and_price_snapshots_from_checkout(): void
    {
        $customer = $this->pelanggan();
        $product = $this->produk([
            'nama_produk' => 'Nama Produk Terbaru',
            'harga' => 50000,
        ]);
        $order = $this->pesanan($customer, ['total_harga' => 25000]);
        $this->item($order, [
            'produk_id' => $product->id,
            'nama_produk' => 'Beras Snapshot Transaksi',
            'berat_kg' => 5,
            'jumlah' => 2,
            'harga_satuan' => 12500,
            'subtotal' => 25000,
        ]);

        $this->actingAs($customer)
            ->get(route('pesanan.show', $order))
            ->assertOk()
            ->assertSee('Beras Snapshot Transaksi')
            ->assertSee('5 kg/kemasan')
            ->assertSee('2 kemasan x')
            ->assertSee('Rp 12.500')
            ->assertSee('Rp 25.000')
            ->assertDontSee('Nama Produk Terbaru')
            ->assertDontSee('Rp 50.000');
    }

    public function test_order_history_is_paginated_and_links_to_order_details(): void
    {
        $customer = $this->pelanggan();
        $orders = [];
        $this->travelTo('2026-01-01 10:00:00');

        for ($index = 1; $index <= 11; $index++) {
            $orders[] = $this->pesanan($customer, [
                'kode_pesanan' => 'ORD-PAGE-'.str_pad((string) $index, 2, '0', STR_PAD_LEFT),
            ]);
            $this->travel(1)->minutes();
        }

        $response = $this->actingAs($customer)
            ->get(route('pesanan.index'))
            ->assertOk()
            ->assertSee(route('pesanan.show', $orders[10]), false)
            ->assertSee(route('pesanan.index', ['page' => 2]), false)
            ->assertSee('ORD-PAGE-11')
            ->assertDontSee('ORD-PAGE-01');

        $this->assertSame(10, $response->viewData('pesanans')->count());
        $this->assertSame(11, $response->viewData('pesanans')->total());

        $this->actingAs($customer)
            ->get(route('pesanan.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('ORD-PAGE-01');
    }

    public function test_admin_is_redirected_from_customer_order_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('pesanan.index'))
            ->assertRedirect(route('owner.dashboard'));
    }

    private function pelanggan(): User
    {
        return User::factory()->create(['role' => 'pelanggan']);
    }

    private function pesanan(User $customer, array $attributes = []): Pesanan
    {
        return Pesanan::create(array_merge([
            'user_id' => $customer->id,
            'kode_pesanan' => 'ORD-'.Str::upper(Str::random(10)),
            'checkout_key' => (string) Str::uuid(),
            'total_harga' => 0,
            'status' => 'menunggu_pembayaran',
            'catatan' => null,
        ], $attributes));
    }

    private function item(Pesanan $order, array $attributes = []): PesananItem
    {
        return PesananItem::create(array_merge([
            'pesanan_id' => $order->id,
            'produk_id' => null,
            'nama_produk' => 'Beras Test',
            'berat_kg' => 5,
            'jumlah' => 1,
            'harga_satuan' => 25000,
            'subtotal' => 25000,
        ], $attributes));
    }

    private function produk(array $attributes = []): Produk
    {
        return Produk::create(array_merge([
            'nama_produk' => 'Beras Katalog',
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'berat_kg' => 5,
            'harga' => 25000,
            'stok' => 10,
            'deskripsi' => 'Produk untuk pengujian riwayat pesanan.',
        ], $attributes));
    }
}
