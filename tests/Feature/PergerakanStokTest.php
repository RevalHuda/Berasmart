<?php

namespace Tests\Feature;

use App\Models\PergerakanStok;
use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class PergerakanStokTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creating_and_adjusting_product_records_stock_changes(): void
    {
        $admin = $this->admin();
        $productData = [
            'nama_produk' => 'Beras Catatan Stok',
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'berat_kg' => 5,
            'harga' => 25000,
            'stok' => 5,
            'deskripsi' => 'Produk untuk uji riwayat.',
        ];

        $this->actingAs($admin)
            ->post(route('produk.store'), $productData)
            ->assertRedirect(route('produk.index'));

        $product = Produk::where('nama_produk', 'Beras Catatan Stok')->firstOrFail();
        $this->assertDatabaseHas('pergerakan_stoks', [
            'produk_id' => $product->id,
            'user_id' => $admin->id,
            'jenis' => PergerakanStok::TYPE_INITIAL,
            'jumlah' => 5,
            'stok_sebelum' => 0,
            'stok_sesudah' => 5,
            'keterangan' => 'Stok awal saat produk dibuat.',
        ]);

        $this->put(route('produk.update', $product), array_merge($productData, [
            'stok' => 8,
            'keterangan_penyesuaian' => 'Penyesuaian hasil stok opname.',
        ]))->assertRedirect(route('produk.index'));

        $this->assertSame(8, $product->fresh()->stok);
        $this->assertDatabaseHas('pergerakan_stoks', [
            'produk_id' => $product->id,
            'user_id' => $admin->id,
            'jenis' => PergerakanStok::TYPE_ADJUSTMENT,
            'jumlah' => 3,
            'stok_sebelum' => 5,
            'stok_sesudah' => 8,
            'keterangan' => 'Penyesuaian hasil stok opname.',
        ]);

        $this->put(route('produk.update', $product), array_merge($productData, [
            'stok' => 2,
            'keterangan_penyesuaian' => 'Koreksi stok rusak.',
        ]))->assertRedirect(route('produk.index'));

        $this->assertSame(2, $product->fresh()->stok);
        $this->assertDatabaseHas('pergerakan_stoks', [
            'produk_id' => $product->id,
            'jenis' => PergerakanStok::TYPE_ADJUSTMENT,
            'jumlah' => 6,
            'stok_sebelum' => 8,
            'stok_sesudah' => 2,
            'keterangan' => 'Koreksi stok rusak.',
        ]);
    }

    public function test_product_stock_update_without_a_reason_is_rejected_without_changes(): void
    {
        $admin = $this->admin();
        $product = $this->produk(['stok' => 5]);

        $this->actingAs($admin)
            ->from(route('produk.edit', $product))
            ->put(route('produk.update', $product), [
                'nama_produk' => $product->nama_produk,
                'jenis_beras' => $product->jenis_beras,
                'kualitas' => $product->kualitas,
                'berat_kg' => $product->berat_kg,
                'harga' => $product->harga,
                'stok' => 8,
                'deskripsi' => $product->deskripsi,
            ])
            ->assertRedirect(route('produk.edit', $product))
            ->assertSessionHasErrors([
                'keterangan_penyesuaian' => 'Keterangan wajib diisi jika stok diubah.',
            ]);

        $this->assertSame(5, $product->fresh()->stok);
        $this->assertDatabaseCount('pergerakan_stoks', 0);
    }

    public function test_stock_history_is_admin_only_and_escapes_notes(): void
    {
        $admin = $this->admin();
        $customer = User::factory()->create(['role' => 'pelanggan']);
        $product = $this->produk();

        PergerakanStok::create([
            'produk_id' => $product->id,
            'user_id' => $admin->id,
            'jenis' => PergerakanStok::TYPE_ADJUSTMENT,
            'jumlah' => 2,
            'stok_sebelum' => 10,
            'stok_sesudah' => 12,
            'referensi_tipe' => 'penyesuaian_produk',
            'referensi_id' => $product->id,
            'keterangan' => '<script>alert(1)</script>',
        ]);

        $this->get(route('pergerakan-stok.index'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($customer)
            ->get(route('pergerakan-stok.index'))
            ->assertRedirect(route('pelanggan.dashboard'));

        $this->actingAs($admin)
            ->get(route('pergerakan-stok.index'))
            ->assertOk()
            ->assertSee('Riwayat Pergerakan Stok')
            ->assertSee('Penyesuaian stok')
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_failed_stock_movement_insert_rolls_back_stock_and_stock_in_record(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('This rollback test uses a SQLite trigger and requires the isolated SQLite test database.');
        }

        $admin = $this->admin();
        $product = $this->produk(['stok' => 10]);

        DB::unprepared(
            "CREATE TRIGGER fail_pergerakan_stok_insert
            BEFORE INSERT ON pergerakan_stoks
            BEGIN
                SELECT RAISE(ABORT, 'forced stock movement failure');
            END"
        );

        $response = null;

        try {
            $response = $this->actingAs($admin)->post(route('stok-masuk.store'), [
                'produk_id' => $product->id,
                'nama_supplier' => 'Supplier Uji',
                'jumlah' => 4,
                'tanggal_masuk' => now()->toDateString(),
            ]);
        } catch (QueryException) {
        } finally {
            DB::unprepared('DROP TRIGGER IF EXISTS fail_pergerakan_stok_insert');
        }

        if ($response !== null) {
            $response->assertServerError();
        }

        $this->assertSame(10, $product->fresh()->stok);
        $this->assertDatabaseCount('stok_masuks', 0);
        $this->assertDatabaseCount('pergerakan_stoks', 0);
    }

    public function test_failed_cancellation_movement_insert_rolls_back_stock_and_order_status(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('This rollback test uses a SQLite trigger and requires the isolated SQLite test database.');
        }

        $customer = User::factory()->create(['role' => 'pelanggan']);
        $product = $this->produk(['stok' => 8]);
        $order = Pesanan::create([
            'user_id' => $customer->id,
            'kode_pesanan' => 'ORD-'.Str::upper(Str::random(10)),
            'checkout_key' => (string) Str::uuid(),
            'total_harga' => 50000,
            'status' => 'menunggu_pembayaran',
        ]);
        PesananItem::create([
            'pesanan_id' => $order->id,
            'produk_id' => $product->id,
            'nama_produk' => $product->nama_produk,
            'berat_kg' => $product->berat_kg,
            'jumlah' => 2,
            'harga_satuan' => 25000,
            'subtotal' => 50000,
        ]);

        DB::unprepared(
            "CREATE TRIGGER fail_pergerakan_stok_insert
            BEFORE INSERT ON pergerakan_stoks
            BEGIN
                SELECT RAISE(ABORT, 'forced stock movement failure');
            END"
        );

        $this->actingAs($customer)
            ->post(route('pesanan.cancel', $order))
            ->assertRedirect(route('pesanan.show', $order))
            ->assertSessionHas('error', 'Pembatalan gagal diproses. Silakan coba kembali atau hubungi admin.');

        DB::unprepared('DROP TRIGGER IF EXISTS fail_pergerakan_stok_insert');

        $this->assertSame(8, $product->fresh()->stok);
        $this->assertDatabaseHas('pesanans', [
            'id' => $order->id,
            'status' => 'menunggu_pembayaran',
        ]);
        $this->assertDatabaseCount('pergerakan_stoks', 0);
    }

    public function test_product_with_a_movement_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $product = $this->produk(['stok' => 0]);

        PergerakanStok::create([
            'produk_id' => $product->id,
            'user_id' => $admin->id,
            'jenis' => PergerakanStok::TYPE_INITIAL,
            'jumlah' => 4,
            'stok_sebelum' => 0,
            'stok_sesudah' => 4,
            'referensi_tipe' => 'produk',
            'referensi_id' => $product->id,
            'keterangan' => 'Riwayat yang harus dipertahankan.',
        ]);

        $this->actingAs($admin)
            ->from(route('produk.index'))
            ->delete(route('produk.destroy', $product))
            ->assertRedirect(route('produk.index'))
            ->assertSessionHasErrors('produk');

        $this->assertModelExists($product->fresh());
        $this->assertDatabaseCount('pergerakan_stoks', 1);
    }

    public function test_migration_snapshots_existing_stock_without_changing_product_balances(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('This migration test requires the isolated SQLite test database.');
        }

        $productWithStock = $this->produk(['stok' => 13]);
        $productWithoutStock = $this->produk([
            'nama_produk' => 'Beras Tanpa Stok',
            'stok' => 0,
        ]);

        Schema::drop('pergerakan_stoks');
        $migration = require database_path('migrations/2026_10_16_164317_create_pergerakan_stoks_table.php');
        $migration->up();

        $this->assertSame(13, $productWithStock->fresh()->stok);
        $this->assertDatabaseHas('pergerakan_stoks', [
            'produk_id' => $productWithStock->id,
            'user_id' => null,
            'jenis' => PergerakanStok::TYPE_ACTIVATION_BALANCE,
            'jumlah' => 13,
            'stok_sebelum' => 0,
            'stok_sesudah' => 13,
            'referensi_tipe' => 'aktivasi_riwayat',
        ]);
        $this->assertDatabaseMissing('pergerakan_stoks', [
            'produk_id' => $productWithoutStock->id,
        ]);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function produk(array $overrides = []): Produk
    {
        return Produk::create(array_merge([
            'nama_produk' => 'Beras Riwayat Stok',
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'berat_kg' => 5,
            'harga' => 25000,
            'stok' => 10,
            'deskripsi' => 'Produk untuk pengujian riwayat stok.',
        ], $overrides));
    }
}
