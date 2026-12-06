<?php

namespace Tests\Feature;

use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use App\Models\TransaksiPenjualan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class LaporanPenjualanTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_combines_paid_orders_and_cashier_sales_for_selected_dates(): void
    {
        $admin = $this->admin();
        $customer = $this->customer();
        $product = $this->product();

        $this->cashierSale($product, [
            'kode_transaksi' => 'BR-REPORT-IN-RANGE',
            'jumlah' => 2,
            'total_harga' => '30000.00',
            'tanggal_transaksi' => '2026-10-10 12:00:00',
        ]);
        $paidOrder = $this->paidOrder($customer, [
            'kode_pesanan' => 'ORD-REPORT-IN-RANGE',
            'total_harga' => '40000.00',
            'created_at' => '2026-10-09 12:00:00',
            'paid_at' => '2026-10-11 10:00:00',
        ]);
        PesananItem::create([
            'pesanan_id' => $paidOrder->id,
            'produk_id' => $product->id,
            'nama_produk' => $product->nama_produk,
            'berat_kg' => $product->berat_kg,
            'jumlah' => 2,
            'harga_satuan' => '20000.00',
            'subtotal' => '40000.00',
        ]);

        $this->cashierSale($product, [
            'kode_transaksi' => 'BR-REPORT-OUT-OF-RANGE',
            'jumlah' => 10,
            'total_harga' => '150000.00',
            'tanggal_transaksi' => '2026-10-12 09:00:00',
        ]);
        $this->paidOrder($customer, [
            'kode_pesanan' => 'ORD-REPORT-PAID-OUT-OF-RANGE',
            'total_harga' => '50000.00',
            'created_at' => '2026-10-10 12:00:00',
            'paid_at' => '2026-10-12 10:00:00',
        ]);
        $this->order($customer, [
            'kode_pesanan' => 'ORD-REPORT-UNPAID',
            'total_harga' => '25000.00',
            'created_at' => '2026-10-10 12:00:00',
        ]);

        $response = $this->actingAs($admin)->get(route('laporan-penjualan.index', [
            'tanggal_awal' => '2026-10-10',
            'tanggal_akhir' => '2026-10-11',
        ]));

        $response->assertOk()
            ->assertViewIs('Laporan.index');
        $this->assertSame(70000.0, (float) $response->viewData('totalOmzet'));
        $this->assertSame(2, (int) $response->viewData('jumlahTransaksi'));
        $this->assertSame(4, (int) $response->viewData('totalKemasan'));
        $this->assertSame(
            ['2026-10-10', '2026-10-11'],
            $response->viewData('penjualanHarian')->pluck('tanggal')->all()
        );
        $this->assertSame(70000.0, (float) $response->viewData('produkTerlaris')->first()->total_omzet);
        $this->assertSame(4, (int) $response->viewData('produkTerlaris')->first()->total_terjual);
    }

    public function test_transaction_page_includes_paid_orders_in_sales_totals_and_order_list(): void
    {
        $admin = $this->admin();
        $customer = $this->customer();
        $product = $this->product();
        $paidOrder = $this->paidOrder($customer, [
            'kode_pesanan' => 'ORD-TRANSACTION-PAGE-PAID',
            'total_harga' => '40000.00',
            'paid_at' => now(),
        ]);
        PesananItem::create([
            'pesanan_id' => $paidOrder->id,
            'produk_id' => $product->id,
            'nama_produk' => $product->nama_produk,
            'berat_kg' => $product->berat_kg,
            'jumlah' => 2,
            'harga_satuan' => '20000.00',
            'subtotal' => '40000.00',
        ]);
        $this->cashierSale($product, [
            'kode_transaksi' => 'BR-TRANSACTION-PAGE',
            'jumlah' => 1,
            'total_harga' => '15000.00',
            'tanggal_transaksi' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('transaksi.index'));

        $response->assertOk()
            ->assertSee('ORD-TRANSACTION-PAGE-PAID')
            ->assertSee('Dibayar')
            ->assertSee('Beras Pandan Wangi x 2');
        $this->assertSame(2, (int) $response->viewData('jumlahTransaksi'));
        $this->assertSame(55000.0, (float) $response->viewData('totalOmzet'));
        $this->assertCount(1, $response->viewData('transaksis'));
    }

    public function test_paid_order_without_paid_at_uses_creation_date_for_report_filter(): void
    {
        $admin = $this->admin();
        $customer = $this->customer();
        $product = $this->product();
        $paidOrder = $this->paidOrder($customer, [
            'kode_pesanan' => 'ORD-REPORT-LEGACY-PAID',
            'total_harga' => '15000.00',
            'paid_at' => null,
        ]);
        $paidOrder->forceFill([
            'created_at' => '2026-10-10 13:00:00',
        ])->save();
        PesananItem::create([
            'pesanan_id' => $paidOrder->id,
            'produk_id' => $product->id,
            'nama_produk' => $product->nama_produk,
            'berat_kg' => $product->berat_kg,
            'jumlah' => 1,
            'harga_satuan' => '15000.00',
            'subtotal' => '15000.00',
        ]);
        $this->assertDatabaseHas('pesanans', [
            'id' => $paidOrder->id,
            'status' => 'dibayar',
            'paid_at' => null,
            'created_at' => '2026-10-10 13:00:00',
        ]);

        $response = $this->actingAs($admin)->get(route('laporan-penjualan.index', [
            'tanggal_awal' => '2026-10-10',
            'tanggal_akhir' => '2026-10-10',
        ]));

        $response->assertOk();
        $this->assertSame(1, (int) $response->viewData('jumlahTransaksi'));
        $this->assertSame(15000.0, (float) $response->viewData('totalOmzet'));
        $this->assertSame('2026-10-10', $response->viewData('penjualanHarian')->first()->tanggal);
    }

    public function test_admin_dashboard_lists_all_order_statuses_but_counts_only_paid_orders_in_sales_summary(): void
    {
        $admin = $this->admin();
        $customer = $this->customer();
        $product = $this->product();
        $paidOrder = $this->paidOrder($customer, [
            'kode_pesanan' => 'ORD-DASHBOARD-PAID',
            'total_harga' => '30000.00',
            'paid_at' => now(),
        ]);
        PesananItem::create([
            'pesanan_id' => $paidOrder->id,
            'produk_id' => $product->id,
            'nama_produk' => $product->nama_produk,
            'berat_kg' => $product->berat_kg,
            'jumlah' => 2,
            'harga_satuan' => '15000.00',
            'subtotal' => '30000.00',
        ]);
        $pendingOrder = $this->order($customer, [
            'kode_pesanan' => 'ORD-DASHBOARD-PENDING',
            'total_harga' => '20000.00',
        ]);
        $this->cashierSale($product, [
            'kode_transaksi' => 'BR-DASHBOARD',
            'jumlah' => 1,
            'total_harga' => '15000.00',
            'tanggal_transaksi' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('ORD-DASHBOARD-PAID')
            ->assertSee('ORD-DASHBOARD-PENDING');
        $this->assertSame(2, (int) $response->viewData('totalTransaksi'));
        $this->assertSame(45000.0, (float) $response->viewData('totalOmzet'));
        $this->assertSame(
            [$pendingOrder->id, $paidOrder->id],
            $response->viewData('pesananTerbaru')->modelKeys()
        );
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function customer(): User
    {
        return User::factory()->create(['role' => 'pelanggan']);
    }

    private function product(): Produk
    {
        return Produk::create([
            'nama_produk' => 'Beras Pandan Wangi',
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'berat_kg' => 5,
            'harga' => '15000.00',
            'stok' => 20,
        ]);
    }

    private function cashierSale(Produk $product, array $overrides): TransaksiPenjualan
    {
        return TransaksiPenjualan::create(array_merge([
            'kode_transaksi' => 'BR-'.Str::upper(Str::random(10)),
            'produk_id' => $product->id,
            'nama_pelanggan' => 'Pelanggan Kasir',
            'jumlah' => 1,
            'harga_satuan' => '15000.00',
            'total_harga' => '15000.00',
            'uang_dibayar' => '15000.00',
            'kembalian' => '0.00',
            'metode_pembayaran' => 'Tunai',
            'tanggal_transaksi' => now(),
        ], $overrides));
    }

    private function order(User $customer, array $overrides = []): Pesanan
    {
        return Pesanan::create(array_merge([
            'user_id' => $customer->id,
            'kode_pesanan' => 'ORD-'.Str::upper(Str::random(10)),
            'checkout_key' => (string) Str::uuid(),
            'total_harga' => '25000.00',
            'status' => 'menunggu_pembayaran',
        ], $overrides));
    }

    private function paidOrder(User $customer, array $overrides = []): Pesanan
    {
        return $this->order($customer, array_merge([
            'status' => 'dibayar',
        ], $overrides));
    }
}
