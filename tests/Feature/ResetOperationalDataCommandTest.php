<?php

namespace Tests\Feature;

use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use App\Models\StokMasuk;
use App\Models\TransaksiPenjualan;
use App\Models\User;
use App\Notifications\PesananBaruNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class ResetOperationalDataCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_preview_does_not_change_operational_data(): void
    {
        $this->createOperationalData();

        $this->artisan('berasmart:reset-operational-data')
            ->expectsOutputToContain('Pratinjau saja: tidak ada data yang diubah.')
            ->assertExitCode(0);

        $this->assertOperationalDataExists();
    }

    public function test_reset_rejects_missing_backup_or_confirmation_without_deleting_data(): void
    {
        $this->createOperationalData();
        $backupPath = tempnam(sys_get_temp_dir(), 'berasmart-backup-');
        $publicBackupPath = tempnam(public_path(), 'berasmart-backup-');

        self::assertNotFalse($backupPath);
        self::assertNotFalse($publicBackupPath);
        file_put_contents($backupPath, 'database backup fixture');
        file_put_contents($publicBackupPath, 'database backup fixture');

        try {
            $this->artisan('berasmart:reset-operational-data', [
                '--backup' => $backupPath,
            ])
                ->expectsOutputToContain('Frasa konfirmasi tidak cocok.')
                ->assertExitCode(1);

            $this->artisan('berasmart:reset-operational-data', [
                '--backup' => $backupPath.'-missing',
                '--confirm' => 'RESET-BERASMART',
            ])
                ->expectsOutputToContain('File backup harus ada')
                ->assertExitCode(1);

            $this->artisan('berasmart:reset-operational-data', [
                '--backup' => $publicBackupPath,
                '--confirm' => 'RESET-BERASMART',
            ])
                ->expectsOutputToContain('File backup harus ada')
                ->assertExitCode(1);

            $this->artisan('berasmart:reset-operational-data', [
                '--backup' => $backupPath,
                '--confirm' => 'WRONG-PHRASE',
            ])
                ->expectsOutputToContain('Frasa konfirmasi tidak cocok.')
                ->assertExitCode(1);
        } finally {
            if (is_file($backupPath)) {
                unlink($backupPath);
            }

            if (is_file($publicBackupPath)) {
                unlink($publicBackupPath);
            }
        }

        $this->assertOperationalDataExists();
    }

    public function test_reset_clears_operational_data_and_preserves_accounts_and_existing_features(): void
    {
        $users = $this->createOperationalData();
        $backupPath = tempnam(sys_get_temp_dir(), 'berasmart-backup-');

        self::assertNotFalse($backupPath);
        file_put_contents($backupPath, 'database backup fixture');

        try {
            $this->artisan('berasmart:reset-operational-data', [
                '--backup' => $backupPath,
                '--confirm' => 'RESET-BERASMART',
            ])
                ->expectsOutputToContain('Verifikasi berhasil: semua tabel operasional yang ditargetkan kosong.')
                ->assertExitCode(0);
        } finally {
            if (is_file($backupPath)) {
                unlink($backupPath);
            }
        }

        $this->assertDatabaseCount('users', 3);
        foreach ($users as $user) {
            $this->assertModelExists($user);
        }
        $this->assertSame(User::ROLE_OWNER, $users['owner']->fresh()->role);
        $this->assertSame(User::ROLE_KARYAWAN_TOKO, $users['employee']->fresh()->role);
        $this->assertSame(User::ROLE_PELANGGAN, $users['customer']->fresh()->role);

        $this->assertDatabaseCount('pesanan_items', 0);
        $this->assertDatabaseCount('pesanans', 0);
        $this->assertDatabaseCount('transaksi_penjualans', 0);
        $this->assertDatabaseCount('pergerakan_stoks', 0);
        $this->assertDatabaseCount('stok_masuks', 0);
        $this->assertDatabaseCount('produk', 0);
        $this->assertDatabaseCount('notifications', 1);
        $this->assertDatabaseHas('notifications', [
            'type' => 'notifikasi_lain',
        ]);

        $ownerDashboard = $this->actingAs($users['owner'])
            ->get(route('owner.dashboard'))
            ->assertOk()
            ->assertSee('Rp 0');

        $this->assertSame(0, $ownerDashboard->viewData('totalTransaksi'));
        $this->assertSame(0, $ownerDashboard->viewData('totalPesananPelanggan'));
        $this->assertSame(0, $ownerDashboard->viewData('totalProduk'));
        $this->assertSame(0.0, (float) $ownerDashboard->viewData('totalOmzet'));

        $employeeDashboard = $this->actingAs($users['employee'])
            ->get(route('karyawan.dashboard'))
            ->assertOk()
            ->assertSee('Rp 0');

        $this->assertSame(0, $employeeDashboard->viewData('totalTransaksiHariIni'));
        $this->assertSame(0.0, $employeeDashboard->viewData('totalPenjualanHariIni'));
        $this->assertSame(0, $employeeDashboard->viewData('jumlahPesananPerluDiproses'));
        $this->assertTrue($employeeDashboard->viewData('pesananStatusCounts')->isEmpty());

        $this->actingAs($users['owner'])
            ->post(route('produk.store'), [
                'nama_produk' => 'Beras Baru',
                'jenis_beras' => 'Premium',
                'kualitas' => 'A',
                'berat_kg' => 5,
                'harga' => 85000,
                'stok' => 4,
                'deskripsi' => 'Produk awal baru.',
            ])
            ->assertRedirect(route('produk.index'));

        $this->assertDatabaseHas('produk', [
            'nama_produk' => 'Beras Baru',
            'stok' => 4,
        ]);
        $this->assertDatabaseCount('pergerakan_stoks', 1);
    }

    /**
     * @return array{owner: User, employee: User, customer: User}
     */
    private function createOperationalData(): array
    {
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);
        $employee = User::factory()->create(['role' => User::ROLE_KARYAWAN_TOKO]);
        $customer = User::factory()->create(['role' => User::ROLE_PELANGGAN]);
        $product = Produk::create([
            'nama_produk' => 'Beras Lama',
            'jenis_beras' => 'Premium',
            'kualitas' => 'A',
            'berat_kg' => 5,
            'harga' => 75000,
            'stok' => 8,
            'deskripsi' => 'Produk uji reset.',
        ]);

        StokMasuk::create([
            'produk_id' => $product->id,
            'nama_supplier' => 'Supplier Uji',
            'jumlah' => 8,
            'harga_beli' => 60000,
            'tanggal_masuk' => now()->toDateString(),
        ]);

        DB::table('pergerakan_stoks')->insert([
            'produk_id' => $product->id,
            'user_id' => $employee->id,
            'jenis' => 'barang_masuk',
            'jumlah' => 8,
            'stok_sebelum' => 0,
            'stok_sesudah' => 8,
            'referensi_tipe' => 'stok_masuk',
            'referensi_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        TransaksiPenjualan::create([
            'kode_transaksi' => 'TRX-RESET-001',
            'produk_id' => $product->id,
            'nama_pelanggan' => 'Pelanggan Uji',
            'jumlah' => 1,
            'harga_satuan' => 75000,
            'total_harga' => 75000,
            'uang_dibayar' => 75000,
            'kembalian' => 0,
            'metode_pembayaran' => 'Tunai',
            'tanggal_transaksi' => now(),
        ]);

        $order = Pesanan::create([
            'user_id' => $customer->id,
            'kode_pesanan' => 'ORD-RESET-001',
            'checkout_key' => (string) Str::uuid(),
            'total_harga' => 75000,
            'status' => 'menunggu_pembayaran',
        ]);

        PesananItem::create([
            'pesanan_id' => $order->id,
            'produk_id' => $product->id,
            'nama_produk' => $product->nama_produk,
            'berat_kg' => $product->berat_kg,
            'jumlah' => 1,
            'harga_satuan' => 75000,
            'subtotal' => 75000,
        ]);

        $owner->notify(new PesananBaruNotification($order));

        DB::table('notifications')->insert([
            'id' => (string) Str::uuid(),
            'type' => PesananBaruNotification::class,
            'notifiable_type' => User::class,
            'notifiable_id' => $owner->id,
            'data' => json_encode(['order_id' => $order->id], JSON_THROW_ON_ERROR),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('notifications')->insert([
            'id' => (string) Str::uuid(),
            'type' => 'notifikasi_lain',
            'notifiable_type' => User::class,
            'notifiable_id' => $owner->id,
            'data' => '{}',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'owner' => $owner,
            'employee' => $employee,
            'customer' => $customer,
        ];
    }

    private function assertOperationalDataExists(): void
    {
        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('produk', 1);
        $this->assertDatabaseCount('stok_masuks', 1);
        $this->assertDatabaseCount('pergerakan_stoks', 1);
        $this->assertDatabaseCount('transaksi_penjualans', 1);
        $this->assertDatabaseCount('pesanans', 1);
        $this->assertDatabaseCount('pesanan_items', 1);
        $this->assertDatabaseCount('notifications', 3);
    }
}
