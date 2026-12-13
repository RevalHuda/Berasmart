<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\TransaksiPenjualan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransaksiPenjualanCetakTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_print_the_selected_saved_transaction(): void
    {
        $owner = User::factory()->create([
            'role' => User::ROLE_OWNER,
        ]);
        $product = $this->product('Beras Pandan Wangi');
        $transaction = $this->transaction($product, [
            'kode_transaksi' => 'BR-PRINT-001',
            'nama_pelanggan' => "Pelanggan Uji <script>alert('x')</script>",
            'jumlah' => 2,
            'total_harga' => '30000.00',
            'uang_dibayar' => '50000.00',
            'kembalian' => '20000.00',
            'metode_pembayaran' => 'Tunai',
        ]);
        $otherTransaction = $this->transaction(
            $this->product('Beras Transaksi Lain'),
            ['kode_transaksi' => 'BR-PRINT-002'],
        );

        $response = $this->actingAs($owner)
            ->get(route('transaksi.cetak', $transaction));

        $response->assertOk()
            ->assertSee('Grosir Beras Bu Nina')
            ->assertSee('BUKTI TRANSAKSI PENJUALAN')
            ->assertSee('BR-PRINT-001')
            ->assertSee('13-12-2026 12:34')
            ->assertSee('Beras Pandan Wangi')
            ->assertSee('2 kemasan')
            ->assertSee('5 kg/kemasan')
            ->assertSee('Rp 15.000,00')
            ->assertSee('Rp 30.000,00')
            ->assertSee('Rp 50.000,00')
            ->assertSee('Rp 20.000,00')
            ->assertSee('Tunai')
            ->assertSee('Cetak')
            ->assertDontSee($otherTransaction->kode_transaksi)
            ->assertDontSee('Beras Transaksi Lain')
            ->assertSee('Pelanggan Uji &lt;script&gt;alert(&#039;x&#039;)&lt;/script&gt;', false)
            ->assertDontSee("<script>alert('x')</script>", false);

        $this->get(route('transaksi.index'))
            ->assertOk()
            ->assertSee(route('transaksi.cetak', $transaction), false);
    }

    public function test_employee_can_print_transaction_from_the_employee_list(): void
    {
        $employee = User::factory()->create([
            'role' => User::ROLE_KARYAWAN_TOKO,
        ]);
        $transaction = $this->transaction(
            $this->product('Beras Rojolele'),
            ['kode_transaksi' => 'BR-PRINT-003'],
        );

        $this->actingAs($employee)
            ->get(route('karyawan.transaksi.index'))
            ->assertOk()
            ->assertSee(route('karyawan.transaksi.cetak', $transaction), false);

        $this->get(route('karyawan.transaksi.cetak', $transaction))
            ->assertOk()
            ->assertSee('BR-PRINT-003')
            ->assertSee('Beras Rojolele');
    }

    public function test_customer_cannot_print_owner_transaction_receipts(): void
    {
        $customer = User::factory()->create([
            'role' => User::ROLE_PELANGGAN,
        ]);
        $transaction = $this->transaction($this->product('Beras Uji'));

        $this->actingAs($customer)
            ->get(route('transaksi.cetak', $transaction))
            ->assertRedirect(route('pelanggan.dashboard'));
    }

    private function product(string $name): Produk
    {
        return Produk::create([
            'nama_produk' => $name,
            'jenis_beras' => 'Premium',
            'kualitas' => 'A',
            'berat_kg' => 5,
            'harga' => 15000,
            'stok' => 10,
            'deskripsi' => 'Produk uji transaksi cetak.',
        ]);
    }

    private function transaction(Produk $product, array $overrides = []): TransaksiPenjualan
    {
        return TransaksiPenjualan::create(array_merge([
            'kode_transaksi' => 'BR-PRINT-DEFAULT',
            'produk_id' => $product->id,
            'nama_pelanggan' => 'Pelanggan Nota',
            'jumlah' => 1,
            'harga_satuan' => '15000.00',
            'total_harga' => '15000.00',
            'uang_dibayar' => '15000.00',
            'kembalian' => '0.00',
            'metode_pembayaran' => 'Transfer',
            'tanggal_transaksi' => '2026-12-13 12:34:00',
        ], $overrides));
    }
}
