<?php

namespace Tests\Feature;

use App\Models\PergerakanStok;
use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use App\Models\StokMasuk;
use App\Models\TransaksiPenjualan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class BusinessOperationsTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create([
            'name' => 'Admin BerasMart',
            'email' => 'admin@berasmart.test',
            'role' => 'admin',
        ]);
    }

    protected function customer(): User
    {
        return User::factory()->create([
            'name' => 'Pelanggan BerasMart',
            'email' => 'pelanggan@berasmart.test',
            'password' => 'password123',
            'role' => 'pelanggan',
        ]);
    }

    protected function produk(array $overrides = []): Produk
    {
        return Produk::create(array_merge([
            'nama_produk' => 'Beras Pandan Wangi',
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'berat_kg' => 5,
            'harga' => 15000,
            'stok' => 20,
            'deskripsi' => 'Beras berkualitas premium untuk kebutuhan rumah tangga.',
        ], $overrides));
    }

    public function test_admin_can_record_stock_in_and_increase_stock(): void
    {
        $admin = $this->admin();
        $produk = $this->produk(['stok' => 10]);

        $response = $this->actingAs($admin)->post(route('stok-masuk.store'), [
            'produk_id' => $produk->id,
            'nama_supplier' => 'CV Maju Makmur',
            'jumlah' => 8,
            'harga_beli' => 12500,
            'tanggal_masuk' => now()->toDateString(),
            'catatan' => 'Pengiriman pertama bulan ini',
        ]);

        $response->assertRedirect(route('stok-masuk.index'));
        $this->assertDatabaseHas('stok_masuks', [
            'produk_id' => $produk->id,
            'jumlah' => 8,
            'nama_supplier' => 'CV Maju Makmur',
        ]);
        $this->assertSame(18, $produk->fresh()->stok);
        $stokMasuk = StokMasuk::where('produk_id', $produk->id)->firstOrFail();
        $this->assertDatabaseHas('pergerakan_stoks', [
            'produk_id' => $produk->id,
            'user_id' => $admin->id,
            'jenis' => PergerakanStok::TYPE_STOCK_IN,
            'jumlah' => 8,
            'stok_sebelum' => 10,
            'stok_sesudah' => 18,
            'referensi_tipe' => 'stok_masuk',
            'referensi_id' => $stokMasuk->id,
        ]);
        $this->assertSame(1, PergerakanStok::where('referensi_tipe', 'stok_masuk')
            ->where('referensi_id', $stokMasuk->id)
            ->count());
    }

    public function test_stock_in_rejects_invalid_quantity_and_keeps_stock_unchanged(): void
    {
        $admin = $this->admin();
        $produk = $this->produk(['stok' => 10]);

        $response = $this->actingAs($admin)->from(route('stok-masuk.create'))->post(route('stok-masuk.store'), [
            'produk_id' => $produk->id,
            'nama_supplier' => 'CV Maju Makmur',
            'jumlah' => 0,
            'harga_beli' => 12000,
            'tanggal_masuk' => now()->toDateString(),
            'catatan' => 'Jumlah tidak valid',
        ]);

        $response->assertSessionHasErrors('jumlah');
        $this->assertSame(10, $produk->fresh()->stok);
        $this->assertDatabaseCount('stok_masuks', 0);
        $this->assertDatabaseCount('pergerakan_stoks', 0);
    }

    public function test_stock_in_rejects_unsigned_integer_overflow_without_changes(): void
    {
        $admin = $this->admin();
        $produk = $this->produk(['stok' => 4294967295]);

        $response = $this->actingAs($admin)->from(route('stok-masuk.create'))
            ->post(route('stok-masuk.store'), [
                'produk_id' => $produk->id,
                'nama_supplier' => 'Supplier Uji',
                'jumlah' => 1,
                'tanggal_masuk' => now()->toDateString(),
            ]);

        $response->assertSessionHasErrors('jumlah');
        $this->assertSame(4294967295, $produk->fresh()->stok);
        $this->assertDatabaseCount('stok_masuks', 0);
        $this->assertDatabaseCount('pergerakan_stoks', 0);
    }

    public function test_product_with_history_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $produk = $this->produk();
        $stokMasuk = StokMasuk::create([
            'produk_id' => $produk->id,
            'nama_supplier' => 'Supplier Uji',
            'jumlah' => 5,
            'tanggal_masuk' => now()->toDateString(),
        ]);
        $transaksi = TransaksiPenjualan::create([
            'kode_transaksi' => 'BR-'.uniqid(),
            'produk_id' => $produk->id,
            'nama_pelanggan' => 'Pelanggan Uji',
            'jumlah' => 1,
            'harga_satuan' => 15000,
            'total_harga' => 15000,
            'uang_dibayar' => 20000,
            'kembalian' => 5000,
            'metode_pembayaran' => 'Tunai',
            'tanggal_transaksi' => now(),
        ]);

        $response = $this->actingAs($admin)
            ->followingRedirects()
            ->delete(route('produk.destroy', $produk));

        $response->assertOk()
            ->assertSee('Produk tidak dapat dihapus karena memiliki riwayat pergerakan stok, stok masuk, atau transaksi penjualan.', false);
        $this->assertDatabaseHas('produk', ['id' => $produk->id]);
        $this->assertDatabaseHas('stok_masuks', ['id' => $stokMasuk->id]);
        $this->assertDatabaseHas('transaksi_penjualans', ['id' => $transaksi->id]);
    }

    public function test_product_referenced_by_pending_order_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $customer = $this->customer();
        $product = $this->produk(['berat_kg' => 15]);

        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $product), ['jumlah' => 2]);
        Http::preventStrayRequests();
        Http::fake([
            'router.project-osrm.org/route/v1/driving/*' => Http::response([
                'code' => 'Ok',
                'routes' => [
                    ['distance' => 10_000],
                ],
            ]),
        ]);
        $this->post(route('checkout.store'), [
            'alamat_pengiriman' => 'Jalan Melati, nomor 8',
            'latitude_pengiriman' => '-7.7000000',
            'longitude_pengiriman' => '110.5000000',
        ]);
        $order = Pesanan::where('user_id', $customer->id)->firstOrFail();

        $this->actingAs($admin)
            ->followingRedirects()
            ->delete(route('produk.destroy', $product))
            ->assertOk()
            ->assertSee('Produk tidak dapat dihapus karena masih dirujuk pesanan yang menunggu pembayaran.');

        $this->assertDatabaseHas('produk', ['id' => $product->id]);
        $this->assertDatabaseHas('pesanans', [
            'id' => $order->id,
            'status' => 'menunggu_pembayaran',
        ]);
        $this->assertDatabaseHas('pesanan_items', [
            'pesanan_id' => $order->id,
            'produk_id' => $product->id,
        ]);
    }

    public function test_product_with_cancelled_order_follows_existing_delete_behavior_without_deleting_order(): void
    {
        $admin = $this->admin();
        $customer = $this->customer();
        $product = $this->produk(['stok' => 8]);
        $order = Pesanan::create([
            'user_id' => $customer->id,
            'kode_pesanan' => 'ORD-CANCELLED-HISTORY',
            'checkout_key' => (string) Str::uuid(),
            'total_harga' => 30000,
            'status' => 'dibatalkan',
        ]);
        $item = PesananItem::create([
            'pesanan_id' => $order->id,
            'produk_id' => $product->id,
            'nama_produk' => $product->nama_produk,
            'berat_kg' => $product->berat_kg,
            'jumlah' => 2,
            'harga_satuan' => 15000,
            'subtotal' => 30000,
        ]);

        $this->actingAs($admin)
            ->delete(route('produk.destroy', $product))
            ->assertRedirect(route('produk.index'))
            ->assertSessionHas('success', 'Produk berhasil dihapus.');

        $this->assertDatabaseMissing('produk', ['id' => $product->id]);
        $this->assertDatabaseHas('pesanans', [
            'id' => $order->id,
            'status' => 'dibatalkan',
        ]);
        $this->assertDatabaseHas('pesanan_items', [
            'id' => $item->id,
            'pesanan_id' => $order->id,
            'produk_id' => null,
            'nama_produk' => $product->nama_produk,
            'jumlah' => 2,
        ]);
    }

    public function test_admin_can_create_update_and_delete_product_without_stock_history(): void
    {
        $admin = $this->admin();
        $productData = [
            'nama_produk' => 'Beras Baru',
            'jenis_beras' => 'Setra Ramos',
            'kualitas' => 'Premium',
            'berat_kg' => 10,
            'harga' => 45000,
            'stok' => 0,
            'deskripsi' => 'Produk untuk uji CRUD.',
        ];

        $response = $this->actingAs($admin)
            ->post(route('produk.store'), $productData);

        $response->assertRedirect(route('produk.index'));
        $this->assertDatabaseHas('produk', [
            'nama_produk' => 'Beras Baru',
            'harga' => 45000,
            'stok' => 0,
        ]);

        $produk = Produk::where('nama_produk', 'Beras Baru')->firstOrFail();
        $updatedData = array_merge($productData, [
            'nama_produk' => 'Beras Baru Premium',
            'harga' => 50000,
            'stok' => 0,
        ]);

        $this->put(route('produk.update', $produk), $updatedData)
            ->assertRedirect(route('produk.index'));
        $this->assertDatabaseHas('produk', [
            'id' => $produk->id,
            'nama_produk' => 'Beras Baru Premium',
            'harga' => 50000,
            'stok' => 0,
        ]);

        $this->delete(route('produk.destroy', $produk))
            ->assertRedirect(route('produk.index'));
        $this->assertDatabaseMissing('produk', ['id' => $produk->id]);
    }

    public function test_product_creation_rejects_invalid_price_weight_and_stock(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->from(route('produk.create'))
            ->post(route('produk.store'), [
                'nama_produk' => 'Produk Tidak Valid',
                'jenis_beras' => 'Pandan Wangi',
                'kualitas' => 'Premium',
                'berat_kg' => 0,
                'harga' => -1,
                'stok' => -1,
            ]);

        $response->assertSessionHasErrors(['berat_kg', 'harga', 'stok']);
        $this->assertDatabaseCount('produk', 0);
    }

    public function test_product_creation_rejects_values_beyond_column_limits(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->from(route('produk.create'))
            ->post(route('produk.store'), [
                'nama_produk' => 'Produk Melebihi Batas',
                'jenis_beras' => 'Pandan Wangi',
                'kualitas' => 'Premium',
                'berat_kg' => 4294967296,
                'harga' => 10000000000,
                'stok' => 4294967296,
            ]);

        $response->assertSessionHasErrors(['berat_kg', 'harga', 'stok']);
        $this->assertDatabaseCount('produk', 0);
    }

    public function test_product_creation_accepts_exact_column_limits(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post(route('produk.store'), [
            'nama_produk' => 'Produk Batas Maksimum',
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'berat_kg' => '4294967295',
            'harga' => '9999999999.99',
            'stok' => '4294967295',
        ]);

        $response->assertRedirect(route('produk.index'));
        $this->assertDatabaseHas('produk', [
            'nama_produk' => 'Produk Batas Maksimum',
            'berat_kg' => 4294967295,
            'harga' => '9999999999.99',
            'stok' => 4294967295,
        ]);
    }

    public function test_product_update_rejects_values_beyond_column_limits(): void
    {
        $admin = $this->admin();
        $produk = $this->produk([
            'nama_produk' => 'Produk Tetap',
            'berat_kg' => 10,
            'harga' => 25000,
            'stok' => 5,
        ]);

        $response = $this->actingAs($admin)->from(route('produk.edit', $produk))
            ->put(route('produk.update', $produk), [
                'nama_produk' => 'Produk Diubah',
                'jenis_beras' => 'Pandan Wangi',
                'kualitas' => 'Premium',
                'berat_kg' => 4294967296,
                'harga' => 10000000000,
                'stok' => 4294967296,
            ]);

        $response->assertSessionHasErrors(['berat_kg', 'harga', 'stok']);
        $this->assertDatabaseHas('produk', [
            'id' => $produk->id,
            'nama_produk' => 'Produk Tetap',
            'berat_kg' => 10,
            'harga' => 25000,
            'stok' => 5,
        ]);
    }

    public function test_sale_reduces_stock_only_on_successful_transaction(): void
    {
        $admin = $this->admin();
        $produk = $this->produk(['stok' => 10, 'harga' => 15000]);

        $response = $this->actingAs($admin)->post(route('transaksi.store'), [
            'produk_id' => $produk->id,
            'nama_pelanggan' => 'Budi Santoso',
            'jumlah' => 3,
            'uang_dibayar' => 50000,
            'metode_pembayaran' => 'Tunai',
        ]);

        $response->assertRedirect(route('transaksi.index'));
        $this->assertSame(7, $produk->fresh()->stok);
        $this->assertDatabaseHas('transaksi_penjualans', [
            'produk_id' => $produk->id,
            'jumlah' => 3,
            'nama_pelanggan' => 'Budi Santoso',
            'metode_pembayaran' => 'Tunai',
        ]);
        $transaksi = TransaksiPenjualan::where('produk_id', $produk->id)->firstOrFail();
        $this->assertDatabaseHas('pergerakan_stoks', [
            'produk_id' => $produk->id,
            'user_id' => $admin->id,
            'jenis' => PergerakanStok::TYPE_CASHIER_SALE,
            'jumlah' => 3,
            'stok_sebelum' => 10,
            'stok_sesudah' => 7,
            'referensi_tipe' => 'transaksi_penjualan',
            'referensi_id' => $transaksi->id,
        ]);
    }

    public function test_sale_accepts_the_maximum_decimal_payment_without_rounding_overflow(): void
    {
        $admin = $this->admin();
        $produk = $this->produk([
            'stok' => 100,
            'harga' => '9999999999.99',
        ]);

        $response = $this->actingAs($admin)->post(route('transaksi.store'), [
            'produk_id' => $produk->id,
            'jumlah' => 100,
            'uang_dibayar' => '999999999999.99',
            'metode_pembayaran' => 'Transfer',
        ]);

        $response->assertRedirect(route('transaksi.index'));
        $this->assertDatabaseHas('transaksi_penjualans', [
            'produk_id' => $produk->id,
            'jumlah' => 100,
            'harga_satuan' => '9999999999.99',
            'total_harga' => '999999999999.00',
            'uang_dibayar' => '999999999999.99',
            'kembalian' => '0.99',
        ]);
        $this->assertSame(0, $produk->fresh()->stok);
        $this->assertSame(1, PergerakanStok::where('jenis', PergerakanStok::TYPE_CASHIER_SALE)
            ->where('produk_id', $produk->id)
            ->count());
    }

    public function test_sale_rejects_a_total_above_decimal_capacity_without_changing_stock(): void
    {
        $admin = $this->admin();
        $produk = $this->produk([
            'stok' => 101,
            'harga' => '9999999999.99',
        ]);

        $response = $this->actingAs($admin)->from(route('transaksi.create'))
            ->post(route('transaksi.store'), [
                'produk_id' => $produk->id,
                'jumlah' => 101,
                'uang_dibayar' => '999999999999.99',
                'metode_pembayaran' => 'Transfer',
            ]);

        $response->assertRedirect(route('transaksi.create'))
            ->assertSessionHasErrors([
                'jumlah' => 'Total transaksi melebihi batas maksimum Rp999.999.999.999,99.',
            ]);
        $this->assertSame(101, $produk->fresh()->stok);
        $this->assertDatabaseCount('transaksi_penjualans', 0);
        $this->assertDatabaseCount('pergerakan_stoks', 0);
    }

    public function test_sale_rejects_payment_above_decimal_capacity_without_changing_stock(): void
    {
        $admin = $this->admin();
        $produk = $this->produk(['stok' => 10, 'harga' => 15000]);

        $response = $this->actingAs($admin)->from(route('transaksi.create'))
            ->post(route('transaksi.store'), [
                'produk_id' => $produk->id,
                'jumlah' => 2,
                'uang_dibayar' => '1000000000000.00',
                'metode_pembayaran' => 'Tunai',
            ]);

        $response->assertRedirect(route('transaksi.create'))
            ->assertSessionHasErrors([
                'uang_dibayar' => 'Nominal pembayaran harus berupa angka desimal yang valid dan tidak melebihi Rp999.999.999.999,99.',
            ]);
        $this->assertSame(10, $produk->fresh()->stok);
        $this->assertDatabaseCount('transaksi_penjualans', 0);
        $this->assertDatabaseCount('pergerakan_stoks', 0);
    }

    public function test_sale_rejects_payment_that_rounds_above_decimal_capacity(): void
    {
        $admin = $this->admin();
        $produk = $this->produk(['stok' => 10, 'harga' => 15000]);

        $response = $this->actingAs($admin)->from(route('transaksi.create'))
            ->post(route('transaksi.store'), [
                'produk_id' => $produk->id,
                'jumlah' => 2,
                'uang_dibayar' => '999999999999.995',
                'metode_pembayaran' => 'Tunai',
            ]);

        $response->assertRedirect(route('transaksi.create'))
            ->assertSessionHasErrors([
                'uang_dibayar' => 'Nominal pembayaran harus berupa angka desimal yang valid dan tidak melebihi Rp999.999.999.999,99.',
            ]);
        $this->assertSame(10, $produk->fresh()->stok);
        $this->assertDatabaseCount('transaksi_penjualans', 0);
        $this->assertDatabaseCount('pergerakan_stoks', 0);
    }

    public function test_sale_uses_server_product_price_instead_of_submitted_price(): void
    {
        $admin = $this->admin();
        $produk = $this->produk(['stok' => 10, 'harga' => 15000]);

        $response = $this->actingAs($admin)->post(route('transaksi.store'), [
            'produk_id' => $produk->id,
            'jumlah' => 2,
            'uang_dibayar' => 30000,
            'metode_pembayaran' => 'Tunai',
            'harga_satuan' => 1,
            'total_harga' => 2,
        ]);

        $response->assertRedirect(route('transaksi.index'));
        $this->assertDatabaseHas('transaksi_penjualans', [
            'produk_id' => $produk->id,
            'jumlah' => 2,
            'harga_satuan' => 15000,
            'total_harga' => 30000,
        ]);
        $this->assertSame(8, $produk->fresh()->stok);
    }

    public function test_sale_is_rejected_when_stock_is_insufficient_and_rolls_back(): void
    {
        $admin = $this->admin();
        $produk = $this->produk(['stok' => 2, 'harga' => 15000]);

        $response = $this->actingAs($admin)->from(route('transaksi.create'))->post(route('transaksi.store'), [
            'produk_id' => $produk->id,
            'nama_pelanggan' => 'Citra',
            'jumlah' => 3,
            'uang_dibayar' => 60000,
            'metode_pembayaran' => 'Transfer',
        ]);

        $response->assertSessionHasErrors('jumlah');
        $this->assertSame(2, $produk->fresh()->stok);
        $this->assertDatabaseCount('transaksi_penjualans', 0);
    }

    public function test_sale_rejects_fractional_package_quantity(): void
    {
        $admin = $this->admin();
        $produk = $this->produk(['stok' => 10]);

        $response = $this->actingAs($admin)->from(route('transaksi.create'))
            ->post(route('transaksi.store'), [
                'produk_id' => $produk->id,
                'jumlah' => 1.5,
                'uang_dibayar' => 50000,
                'metode_pembayaran' => 'Tunai',
            ]);

        $response->assertSessionHasErrors('jumlah');
        $this->assertSame(10, $produk->fresh()->stok);
        $this->assertDatabaseCount('transaksi_penjualans', 0);
    }

    public function test_sale_rejects_insufficient_payment_without_changing_stock(): void
    {
        $admin = $this->admin();
        $produk = $this->produk(['stok' => 10, 'harga' => 15000]);

        $response = $this->actingAs($admin)->from(route('transaksi.create'))
            ->post(route('transaksi.store'), [
                'produk_id' => $produk->id,
                'jumlah' => 2,
                'uang_dibayar' => 1000,
                'metode_pembayaran' => 'Tunai',
            ]);

        $response->assertSessionHasErrors('uang_dibayar');
        $this->assertSame(10, $produk->fresh()->stok);
        $this->assertDatabaseCount('transaksi_penjualans', 0);
    }

    public function test_recommendation_returns_matching_product_when_criteria_fit(): void
    {
        $customer = $this->customer();

        $recommendedProduct = $this->produk([
            'nama_produk' => 'Beras Premium Wangi',
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'berat_kg' => 5,
            'harga' => 16000,
            'stok' => 12,
        ]);

        $this->produk([
            'nama_produk' => 'Beras Kepala Putih',
            'jenis_beras' => 'Setra Ramos',
            'kualitas' => 'Biasa',
            'berat_kg' => 5,
            'harga' => 14000,
            'stok' => 10,
        ]);

        $response = $this->actingAs($customer)->post(route('rekomendasi.proses'), [
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'anggaran' => 500000,
            'jumlah' => 20,
        ]);

        $response->assertOk()
            ->assertSee('Beras Premium Wangi')
            ->assertSee('Stok tersedia')
            ->assertSee('12 kemasan')
            ->assertSee('Rp 64.000')
            ->assertSee('Lihat Detail Produk')
            ->assertSee(route('katalog.show', $recommendedProduct), false);

        $produkRekomendasi = $response->viewData('produkRekomendasi');
        $this->assertFalse($produkRekomendasi->isEmpty());
        $this->assertSame('Beras Premium Wangi', $produkRekomendasi->first()->nama_produk);
    }

    public function test_recommendation_quantity_enforces_controller_minimum(): void
    {
        $customer = $this->customer();

        $this->produk([
            'nama_produk' => 'Beras Batas Minimum',
            'berat_kg' => 1,
            'harga' => 15000,
            'stok' => 2,
        ]);

        $payload = [
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'anggaran' => 15000,
        ];

        $this->actingAs($customer)
            ->from(route('rekomendasi.index'))
            ->post(route('rekomendasi.proses'), $payload + ['jumlah' => 0.99])
            ->assertRedirect(route('rekomendasi.index'))
            ->assertSessionHasErrors('jumlah');

        $response = $this->post(route('rekomendasi.proses'), $payload + ['jumlah' => 1])
            ->assertOk();

        $produkRekomendasi = $response->viewData('produkRekomendasi');

        $this->assertCount(1, $produkRekomendasi);
        $this->assertSame('Beras Batas Minimum', $produkRekomendasi->first()->nama_produk);
    }

    public function test_recommendation_returns_empty_when_no_product_matches(): void
    {
        $customer = $this->customer();

        $this->produk([
            'nama_produk' => 'Beras Tradisional',
            'jenis_beras' => 'Setra Ramos',
            'kualitas' => 'Biasa',
            'berat_kg' => 5,
            'harga' => 12000,
            'stok' => 8,
        ]);

        $response = $this->actingAs($customer)->post(route('rekomendasi.proses'), [
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'anggaran' => 20000,
            'jumlah' => 100,
        ]);

        $response->assertOk()
            ->assertSee('Belum ditemukan produk yang sesuai.')
            ->assertSee('Periksa kembali anggaran, jumlah kebutuhan, stok');

        $this->assertTrue($response->viewData('produkRekomendasi')->isEmpty());
    }

    public function test_recommendation_excludes_products_with_zero_stock(): void
    {
        $customer = $this->customer();
        $this->produk([
            'nama_produk' => 'Beras Habis',
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'harga' => 10000,
            'stok' => 0,
        ]);

        $response = $this->actingAs($customer)->post(route('rekomendasi.proses'), [
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'anggaran' => 50000,
            'jumlah' => 5,
        ]);

        $response->assertOk();
        $this->assertTrue($response->viewData('produkRekomendasi')->isEmpty());
    }

    public function test_dashboard_and_report_work_when_database_is_empty(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('laporan-penjualan.index', ['tanggal_awal' => now()->toDateString(), 'tanggal_akhir' => now()->toDateString()]))
            ->assertOk()
            ->assertViewIs('Laporan.index');
    }

    public function test_admin_workflow_forms_render_admin_navigation(): void
    {
        $admin = $this->admin();
        $produk = $this->produk();
        $formRoutes = [
            route('produk.create'),
            route('produk.edit', $produk),
            route('stok-masuk.create'),
            route('transaksi.create'),
        ];

        foreach ($formRoutes as $url) {
            $this->actingAs($admin)->get($url)
                ->assertOk()
                ->assertSee(route('owner.dashboard'), false)
                ->assertSee(route('laporan-penjualan.index'), false)
                ->assertSee(route('pergerakan-stok.index'), false)
                ->assertSee(route('admin.logout'), false);
        }
    }

    public function test_report_aggregates_only_transactions_in_selected_period(): void
    {
        $admin = $this->admin();
        $produk = $this->produk();

        foreach ([
            ['jumlah' => 2, 'total_harga' => 30000, 'tanggal_transaksi' => '2026-10-10 12:00:00'],
            ['jumlah' => 3, 'total_harga' => 45000, 'tanggal_transaksi' => '2026-10-11 15:00:00'],
            ['jumlah' => 10, 'total_harga' => 150000, 'tanggal_transaksi' => '2026-10-12 09:00:00'],
        ] as $index => $sale) {
            TransaksiPenjualan::create(array_merge($sale, [
                'kode_transaksi' => 'BR-REPORT-'.$index,
                'produk_id' => $produk->id,
                'harga_satuan' => 15000,
                'uang_dibayar' => $sale['total_harga'],
                'kembalian' => 0,
                'metode_pembayaran' => 'Tunai',
            ]));
        }

        $response = $this->actingAs($admin)->get(route('laporan-penjualan.index', [
            'tanggal_awal' => '2026-10-10',
            'tanggal_akhir' => '2026-10-11',
        ]));

        $response->assertOk()
            ->assertViewIs('Laporan.index');
        $this->assertSame(75000.0, (float) $response->viewData('totalOmzet'));
        $this->assertSame(2, (int) $response->viewData('jumlahTransaksi'));
        $this->assertSame(5, (int) $response->viewData('totalKemasan'));
        $this->assertCount(2, $response->viewData('penjualanHarian'));
        $this->assertSame('5', (string) $response->viewData('produkTerlaris')->first()->total_terjual);
    }
}
