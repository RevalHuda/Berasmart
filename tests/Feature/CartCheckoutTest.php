<?php

namespace Tests\Feature;

use App\Models\PergerakanStok;
use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class CartCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function pelanggan(): User
    {
        return User::factory()->create([
            'role' => 'pelanggan',
        ]);
    }

    private function produk(array $attributes = []): Produk
    {
        return Produk::create(array_merge([
            'nama_produk' => 'Beras Pandan Wangi',
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'berat_kg' => 5,
            'harga' => 25000,
            'stok' => 10,
            'deskripsi' => 'Beras untuk kebutuhan harian.',
        ], $attributes));
    }

    private function lokasiPengiriman(): array
    {
        return [
            'alamat_pengiriman' => 'Jalan Melati, nomor 8',
            'latitude_pengiriman' => '-7.7000000',
            'longitude_pengiriman' => '110.5000000',
        ];
    }

    private function fakeJarakOsrm(int|float $distance): void
    {
        $this->fakeResponsOsrm([
            'code' => 'Ok',
            'routes' => [
                ['distance' => $distance],
            ],
        ]);
    }

    private function fakeResponsOsrm(array $payload, int $status = 200): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'router.project-osrm.org/route/v1/driving/*' => Http::response($payload, $status),
        ]);
    }

    private function checkout(array $data = []): TestResponse
    {
        return $this->post(route('checkout.store'), array_merge($this->lokasiPengiriman(), $data));
    }

    private function assertCheckoutTidakMengubahStok(Produk $produk, int $expectedStock): void
    {
        $this->assertSame($expectedStock, $produk->fresh()->stok);
        $this->assertDatabaseCount('pesanans', 0);
        $this->assertDatabaseCount('pesanan_items', 0);
        $this->assertDatabaseCount('pergerakan_stoks', 0);
    }

    public function test_customer_can_add_product_to_cart_using_database_price(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk();

        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), [
                'jumlah' => 2,
                'harga' => 1,
                'total_harga' => 2,
            ])
            ->assertRedirect(route('keranjang.index'));

        $this->get(route('keranjang.index'))
            ->assertOk()
            ->assertSee('Beras Pandan Wangi')
            ->assertSee('Rp 25.000')
            ->assertSee('Rp 50.000');
    }

    public function test_guest_cannot_access_cart_or_checkout(): void
    {
        $this->get(route('keranjang.index'))
            ->assertRedirect(route('pelanggan.login', ['redirect' => route('keranjang.index')]));

        $this->get(route('checkout.index'))
            ->assertRedirect(route('pelanggan.login', ['redirect' => route('checkout.index')]));

        $produk = $this->produk();
        $this->post(route('keranjang.items.store', $produk), ['jumlah' => 1])
            ->assertRedirect(route('pelanggan.login', ['redirect' => route('keranjang.items.store', $produk)]));

        $this->post(route('checkout.store'))
            ->assertRedirect(route('pelanggan.login', ['redirect' => route('checkout.store')]));
    }

    public function test_catalog_only_offers_add_to_cart_for_products_with_stock(): void
    {
        $customer = $this->pelanggan();
        $availableProduct = $this->produk(['nama_produk' => 'Beras Tersedia', 'stok' => 2]);
        $soldOutProduct = $this->produk(['nama_produk' => 'Beras Habis', 'stok' => 0]);

        $this->actingAs($customer)
            ->get(route('katalog.index'))
            ->assertOk()
            ->assertSee('Beras Tersedia')
            ->assertSee(route('keranjang.items.store', $availableProduct), false)
            ->assertSee('Beras Habis')
            ->assertDontSee(route('keranjang.items.store', $soldOutProduct), false)
            ->assertSee('Produk sedang habis');
    }

    public function test_catalog_shows_dashboard_return_link_only_to_authenticated_customers(): void
    {
        $catalogUrl = route('katalog.index');

        $this->get($catalogUrl)
            ->assertRedirect(route('pelanggan.login', ['redirect' => $catalogUrl]));

        $this->actingAs($this->pelanggan())
            ->get($catalogUrl)
            ->assertOk()
            ->assertSee('<a class="catalog-dashboard-link" href="'.route('pelanggan.dashboard').'">', false)
            ->assertSee('Kembali ke Dashboard');
    }

    public function test_customer_can_view_product_detail_page(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['nama_produk' => 'Beras Detail', 'jenis_beras' => 'Premium']);

        $this->actingAs($customer)
            ->get(route('katalog.show', $produk))
            ->assertOk()
            ->assertSee('Beras Detail')
            ->assertSee('Rp 25.000')
            ->assertSee('Tambah ke Keranjang')
            ->assertSee('Minimal pembelian');
    }

    public function test_customer_can_add_product_to_cart_from_detail_page_using_weight(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['nama_produk' => 'Beras Untuk Detail', 'stok' => 10, 'berat_kg' => 5]);

        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah_kg' => 10])
            ->assertRedirect(route('keranjang.index'));

        $this->get(route('keranjang.index'))
            ->assertOk()
            ->assertSee('Beras Untuk Detail')
            ->assertSee('Rp 50.000');
    }

    public function test_product_detail_rejects_quantity_below_single_pack_weight(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['stok' => 10, 'berat_kg' => 5]);

        $this->actingAs($customer)
            ->from(route('katalog.show', $produk))
            ->post(route('keranjang.items.store', $produk), ['jumlah_kg' => 4])
            ->assertSessionHasErrors('jumlah_kg');

        $this->get(route('keranjang.index'))
            ->assertOk()
            ->assertSee('Keranjang Anda masih kosong.');
    }

    public function test_admin_cannot_access_customer_cart_or_checkout(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('keranjang.index'))
            ->assertRedirect(route('owner.dashboard'));

        $this->get(route('checkout.index'))
            ->assertRedirect(route('owner.dashboard'));
    }

    public function test_cart_rejects_invalid_and_over_stock_quantities(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['stok' => 3]);

        foreach ([0, -1, 1.5, 4] as $quantity) {
            $this->actingAs($customer)
                ->from(route('katalog.index'))
                ->post(route('keranjang.items.store', $produk), ['jumlah' => $quantity])
                ->assertSessionHasErrors('jumlah');
        }

        $cartResponse = $this->get(route('keranjang.index'));
        $this->assertSame([], $cartResponse->viewData('items'));
    }

    public function test_product_with_no_stock_cannot_be_added_to_cart(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['stok' => 0]);

        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 1])
            ->assertSessionHasErrors('produk');

        $cartResponse = $this->get(route('keranjang.index'));
        $this->assertSame([], $cartResponse->viewData('items'));
    }

    public function test_cart_data_is_not_shared_between_customers(): void
    {
        $firstCustomer = $this->pelanggan();
        $secondCustomer = $this->pelanggan();
        $produk = $this->produk();

        $this->actingAs($firstCustomer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 2]);

        $this->actingAs($secondCustomer)
            ->get(route('katalog.index'))
            ->assertOk()
            ->assertSee('Keranjang (0)');

        $this->get(route('keranjang.index'))
            ->assertOk()
            ->assertSee('Keranjang Anda masih kosong.')
            ->assertDontSee('Beras Pandan Wangi');
    }

    public function test_customer_can_update_and_remove_cart_items(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk();

        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 2]);

        $this->patch(route('keranjang.items.update', $produk), ['jumlah' => 3])
            ->assertRedirect(route('keranjang.index'));
        $this->get(route('keranjang.index'))->assertSee('Rp 75.000');

        $this->delete(route('keranjang.items.destroy', $produk))
            ->assertRedirect(route('keranjang.index'));
        $this->get(route('keranjang.index'))
            ->assertSee('Keranjang Anda masih kosong.');
    }

    public function test_cart_shows_and_allows_removing_a_product_deleted_after_it_was_added(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk();

        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 2]);
        $produk->delete();

        $this->get(route('keranjang.index'))
            ->assertOk()
            ->assertSee('Produk tidak lagi tersedia')
            ->assertSee('Hapus');

        $this->delete(route('keranjang.items.destroy', $produk->id))
            ->assertRedirect(route('keranjang.index'));

        $this->get(route('keranjang.index'))
            ->assertOk()
            ->assertSee('Keranjang Anda masih kosong.');
    }

    public function test_checkout_recalculates_current_prices_and_reduces_stock_once(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['harga' => 25000, 'stok' => 10]);

        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 2]);

        $produk->update(['harga' => 30000, 'berat_kg' => 15]);
        $this->fakeJarakOsrm(10_000);

        $this->checkout([
            'catatan' => 'Tolong hubungi sebelum dikirim.',
            'user_id' => 99999,
            'total_harga' => 1,
            'status' => 'lunas',
            'uang_dibayar' => 0,
        ])->assertRedirect(route('pesanan.show', Pesanan::where('user_id', $customer->id)->first()));

        $pesanan = Pesanan::with('items')->where('user_id', $customer->id)->firstOrFail();
        $this->assertSame($customer->id, $pesanan->user_id);
        $this->assertSame('menunggu_pembayaran', $pesanan->status);
        $this->assertSame('60000.00', $pesanan->total_harga);
        $this->assertSame('Jalan Melati, nomor 8', $pesanan->alamat_pengiriman);
        $this->assertSame('-7.7000000', $pesanan->latitude_pengiriman);
        $this->assertSame('110.5000000', $pesanan->longitude_pengiriman);
        $this->assertSame('10000.00', $pesanan->jarak_pengiriman_meter);
        $this->assertSame('30000.00', $pesanan->items->first()->harga_satuan);
        $this->assertSame('60000.00', $pesanan->items->first()->subtotal);
        $this->assertSame(8, $produk->fresh()->stok);
        $this->assertSame(1, Pesanan::where('user_id', $customer->id)->count());
        $pesananItem = $pesanan->items->first();
        $this->assertDatabaseHas('pergerakan_stoks', [
            'produk_id' => $produk->id,
            'user_id' => $customer->id,
            'jenis' => PergerakanStok::TYPE_CHECKOUT,
            'jumlah' => 2,
            'stok_sebelum' => 10,
            'stok_sesudah' => 8,
            'referensi_tipe' => 'pesanan_item',
            'referensi_id' => $pesananItem->id,
        ]);

        $this->post(route('checkout.store'))
            ->assertRedirect(route('pesanan.show', $pesanan));
        $this->assertSame(1, Pesanan::where('user_id', $customer->id)->count());
        $this->assertSame(8, $produk->fresh()->stok);
        $this->assertSame(1, PergerakanStok::where('referensi_tipe', 'pesanan_item')
            ->where('referensi_id', $pesananItem->id)
            ->count());
    }

    public function test_checkout_accepts_the_maximum_decimal_total_without_rounding_error(): void
    {
        $customer = $this->pelanggan();
        $maximumSubtotalProduct = $this->produk([
            'nama_produk' => 'Beras Nilai Maksimum',
            'harga' => '9999999999.99',
            'stok' => 100,
        ]);
        $finalCentProduct = $this->produk([
            'nama_produk' => 'Beras Satu Sen',
            'harga' => '0.99',
            'stok' => 1,
        ]);

        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $maximumSubtotalProduct), ['jumlah' => 100])
            ->assertRedirect(route('keranjang.index'));
        $this->post(route('keranjang.items.store', $finalCentProduct), ['jumlah' => 1])
            ->assertRedirect(route('keranjang.index'));

        $this->fakeJarakOsrm(10_000);
        $this->checkout()
            ->assertRedirect(route('pesanan.show', Pesanan::where('user_id', $customer->id)->first()));

        $order = Pesanan::with('items')->where('user_id', $customer->id)->firstOrFail();
        $this->assertSame('999999999999.99', $order->total_harga);
        $this->assertDatabaseHas('pesanan_items', [
            'pesanan_id' => $order->id,
            'produk_id' => $maximumSubtotalProduct->id,
            'subtotal' => '999999999999.00',
        ]);
        $this->assertDatabaseHas('pesanan_items', [
            'pesanan_id' => $order->id,
            'produk_id' => $finalCentProduct->id,
            'subtotal' => '0.99',
        ]);
        $this->assertSame(0, $maximumSubtotalProduct->fresh()->stok);
        $this->assertSame(0, $finalCentProduct->fresh()->stok);
    }

    public function test_checkout_rejects_a_total_above_decimal_capacity_without_partial_changes(): void
    {
        $customer = $this->pelanggan();
        $maximumSubtotalProduct = $this->produk([
            'nama_produk' => 'Beras Nilai Maksimum',
            'harga' => '9999999999.99',
            'stok' => 100,
        ]);
        $overLimitProduct = $this->produk([
            'nama_produk' => 'Beras Melebihi Batas',
            'harga' => '1.00',
            'stok' => 1,
        ]);

        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $maximumSubtotalProduct), ['jumlah' => 100])
            ->assertRedirect(route('keranjang.index'));
        $this->post(route('keranjang.items.store', $overLimitProduct), ['jumlah' => 1])
            ->assertRedirect(route('keranjang.index'));

        $this->fakeJarakOsrm(10_000);
        $this->checkout()
            ->assertSessionHasErrors([
                'cart' => 'Total belanja melebihi batas transaksi yang dapat diproses.',
            ]);

        $this->assertSame(100, $maximumSubtotalProduct->fresh()->stok);
        $this->assertSame(1, $overLimitProduct->fresh()->stok);
        $this->assertDatabaseCount('pesanans', 0);
        $this->assertDatabaseCount('pesanan_items', 0);
        $this->assertDatabaseCount('pergerakan_stoks', 0);
    }

    public function test_checkout_rejects_changed_stock_and_preserves_cart(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['stok' => 5]);

        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 4]);
        $produk->update(['stok' => 2]);

        $this->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('Ada produk yang sudah tidak tersedia, stoknya berubah, atau total belanja melewati batas transaksi.');

        $this->fakeJarakOsrm(10_000);
        $this->checkout()
            ->assertSessionHasErrors('cart');

        $this->assertSame(2, $produk->fresh()->stok);
        $this->assertSame(0, Pesanan::where('user_id', $customer->id)->count());
        $this->assertDatabaseCount('pergerakan_stoks', 0);
        $this->get(route('keranjang.index'))->assertSee('Beras Pandan Wangi');
    }

    public function test_checkout_rejects_deleted_products_without_creating_order(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk();

        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 1]);
        $produk->delete();

        $this->fakeJarakOsrm(10_000);
        $this->checkout()
            ->assertSessionHasErrors('cart');

        $this->assertSame(0, Pesanan::where('user_id', $customer->id)->count());
    }

    public function test_customer_cannot_view_another_customers_order(): void
    {
        $firstCustomer = $this->pelanggan();
        $secondCustomer = $this->pelanggan();
        $produk = $this->produk(['berat_kg' => 25]);

        $this->actingAs($firstCustomer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 1]);
        $this->fakeJarakOsrm(10_000);
        $this->checkout();
        $pesanan = Pesanan::firstOrFail();

        $this->actingAs($secondCustomer)
            ->get(route('pesanan.show', $pesanan))
            ->assertNotFound();
    }

    public function test_admin_can_view_customer_orders_without_counting_them_as_paid_sales(): void
    {
        $customer = $this->pelanggan();
        $admin = User::factory()->create(['role' => 'admin']);
        $produk = $this->produk(['berat_kg' => 15]);

        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 2]);
        $this->fakeJarakOsrm(10_000);
        $this->checkout();
        $cancelledOrder = Pesanan::create([
            'user_id' => $customer->id,
            'kode_pesanan' => 'ORD-ADMIN-CANCELLED',
            'checkout_key' => (string) Str::uuid(),
            'total_harga' => 25000,
            'status' => 'dibatalkan',
        ]);
        PesananItem::create([
            'pesanan_id' => $cancelledOrder->id,
            'produk_id' => $produk->id,
            'nama_produk' => $produk->nama_produk,
            'berat_kg' => $produk->berat_kg,
            'jumlah' => 1,
            'harga_satuan' => 25000,
            'subtotal' => 25000,
        ]);

        $this->actingAs($admin)
            ->get(route('transaksi.index'))
            ->assertOk()
            ->assertSee('Pesanan Pelanggan')
            ->assertSee('menunggu pembayaran')
            ->assertSee('Dibatalkan')
            ->assertSee($cancelledOrder->kode_pesanan)
            ->assertSee($customer->name);

        $this->assertDatabaseMissing('transaksi_penjualans', [
            'nama_pelanggan' => $customer->name,
        ]);

        $report = $this->get(route('laporan-penjualan.index'))
            ->assertOk();
        $this->assertSame(0.0, (float) $report->viewData('totalOmzet'));
    }

    public function test_checkout_note_is_validated(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk();

        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 1]);

        $this->checkout(['catatan' => str_repeat('x', 1001)])
            ->assertSessionHasErrors('catatan');

        $this->assertSame(10, $produk->fresh()->stok);
        $this->assertSame(0, Pesanan::where('user_id', $customer->id)->count());
    }

    public function test_checkout_accepts_exactly_25_kg_at_exactly_10_km_and_saves_location(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['berat_kg' => 5, 'stok' => 10]);
        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 5]);
        $this->fakeJarakOsrm(10_000);

        $this->checkout()
            ->assertRedirect(route('pesanan.show', Pesanan::where('user_id', $customer->id)->first()));

        $order = Pesanan::where('user_id', $customer->id)->firstOrFail();
        $this->assertDatabaseHas('pesanans', [
            'id' => $order->id,
            'alamat_pengiriman' => 'Jalan Melati, nomor 8',
            'latitude_pengiriman' => '-7.7000000',
            'longitude_pengiriman' => '110.5000000',
            'jarak_pengiriman_meter' => 10_000,
        ]);
        $this->assertSame(5, $order->items->sum('jumlah'));
        $this->assertSame(5, $produk->fresh()->stok);
        $this->assertDatabaseCount('pergerakan_stoks', 1);
        Http::assertSent(fn (HttpRequest $request): bool => $request->url()
            === 'https://router.project-osrm.org/route/v1/driving/110.4328749,-7.7613138;110.5000000,-7.7000000?overview=false&steps=false');
    }

    public function test_checkout_accepts_exactly_100_kg_when_route_exceeds_10_km(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['berat_kg' => 25, 'stok' => 10]);
        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 4]);
        $this->fakeJarakOsrm(10_000.01);

        $this->checkout()
            ->assertRedirect(route('pesanan.show', Pesanan::where('user_id', $customer->id)->first()));

        $order = Pesanan::where('user_id', $customer->id)->firstOrFail();
        $this->assertDatabaseHas('pesanans', [
            'id' => $order->id,
            'jarak_pengiriman_meter' => 10_000.01,
        ]);
        $this->assertSame(6, $produk->fresh()->stok);
        $this->assertDatabaseCount('pergerakan_stoks', 1);
    }

    public function test_checkout_rejects_24_kg_for_route_at_or_below_10_km_without_side_effects(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['berat_kg' => 6, 'stok' => 10]);
        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 4]);
        $this->fakeJarakOsrm(10_000);

        $this->checkout()
            ->assertSessionHasErrors([
                'cart' => 'Jarak rute pengiriman 10.000,00 meter; berat keranjang Anda 24 kg, sedangkan minimal pembelian untuk jarak ini adalah 25 kg.',
            ]);

        $this->assertCheckoutTidakMengubahStok($produk, 10);
    }

    public function test_checkout_rejects_99_kg_for_route_over_10_km_without_side_effects(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['berat_kg' => 33, 'stok' => 10]);
        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 3]);
        $this->fakeJarakOsrm(10_001);

        $this->checkout()
            ->assertSessionHasErrors([
                'cart' => 'Jarak rute pengiriman 10.001,00 meter; berat keranjang Anda 99 kg, sedangkan minimal pembelian untuk jarak ini adalah 100 kg.',
            ]);

        $this->assertCheckoutTidakMengubahStok($produk, 10);
    }

    public function test_checkout_rejects_out_of_range_coordinates_before_calling_osrm(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['berat_kg' => 25]);
        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 1]);
        Http::preventStrayRequests();

        $this->post(route('checkout.store'), [
            'alamat_pengiriman' => 'Jalan Melati, nomor 8',
            'latitude_pengiriman' => 91,
            'longitude_pengiriman' => 181,
        ])->assertSessionHasErrors([
            'latitude_pengiriman' => 'Latitude lokasi pengiriman harus berada antara -90 dan 90.',
            'longitude_pengiriman' => 'Longitude lokasi pengiriman harus berada antara -180 dan 180.',
        ]);

        $this->assertCheckoutTidakMengubahStok($produk, 10);
    }

    public function test_checkout_requires_delivery_address_and_coordinates(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['berat_kg' => 25]);
        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 1]);
        Http::preventStrayRequests();

        $this->post(route('checkout.store'))
            ->assertSessionHasErrors([
                'alamat_pengiriman' => 'Alamat atau petunjuk lokasi pengiriman wajib diisi.',
                'latitude_pengiriman' => 'Pilih titik lokasi pengiriman pada peta.',
                'longitude_pengiriman' => 'Pilih titik lokasi pengiriman pada peta.',
            ]);

        $this->assertCheckoutTidakMengubahStok($produk, 10);
    }

    public function test_checkout_rejects_when_osrm_cannot_be_reached_without_side_effects(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['berat_kg' => 25]);
        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 1]);
        Http::preventStrayRequests();
        Http::fake([
            'router.project-osrm.org/route/v1/driving/*' => Http::failedConnection(),
        ]);

        $this->checkout()
            ->assertSessionHasErrors([
                'alamat_pengiriman' => 'Layanan peta rute sedang tidak dapat dihubungi atau mengalami timeout. Silakan coba lagi.',
            ]);

        $this->assertCheckoutTidakMengubahStok($produk, 10);
    }

    public function test_checkout_rejects_osrm_http_errors_without_side_effects(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['berat_kg' => 25]);
        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 1]);
        $this->fakeResponsOsrm([], 503);

        $this->checkout()
            ->assertSessionHasErrors([
                'alamat_pengiriman' => 'Layanan peta rute sedang bermasalah. Silakan coba lagi beberapa saat.',
            ]);

        $this->assertCheckoutTidakMengubahStok($produk, 10);
    }

    public function test_checkout_rejects_when_osrm_finds_no_route_without_side_effects(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['berat_kg' => 25]);
        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 1]);
        $this->fakeResponsOsrm([
            'code' => 'NoRoute',
            'routes' => [],
        ]);

        $this->checkout()
            ->assertSessionHasErrors([
                'alamat_pengiriman' => 'Rute pengiriman tidak ditemukan atau layanan peta memberikan data yang tidak valid. Periksa titik lokasi Anda.',
            ]);

        $this->assertCheckoutTidakMengubahStok($produk, 10);
    }

    public function test_checkout_rejects_malformed_osrm_distance_without_side_effects(): void
    {
        $customer = $this->pelanggan();
        $produk = $this->produk(['berat_kg' => 25]);
        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $produk), ['jumlah' => 1]);
        $this->fakeResponsOsrm([
            'code' => 'Ok',
            'routes' => [
                ['distance' => '10000'],
            ],
        ]);

        $this->checkout()
            ->assertSessionHasErrors([
                'alamat_pengiriman' => 'Rute pengiriman tidak ditemukan atau layanan peta memberikan data yang tidak valid. Periksa titik lokasi Anda.',
            ]);

        $this->assertCheckoutTidakMengubahStok($produk, 10);
    }
}
