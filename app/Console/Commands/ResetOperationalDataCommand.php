<?php

namespace App\Console\Commands;

use App\Notifications\PesananBaruNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetOperationalDataCommand extends Command
{
    protected $signature = 'berasmart:reset-operational-data
        {--backup= : Path to a completed database backup file}
        {--confirm= : Must equal RESET-BERASMART to execute the reset}';

    protected $description = 'Preview or safely reset BerasMart operational data';

    private const CONFIRMATION_PHRASE = 'RESET-BERASMART';

    /**
     * @var array<int, string>
     */
    private const ORDER_NOTIFICATION_TYPES = [
        PesananBaruNotification::TYPE,
        PesananBaruNotification::class,
    ];

    public function handle(): int
    {
        $this->displayDatabaseTarget();
        $this->displayCounts($this->operationalRecordCounts());

        $backupOption = $this->option('backup');
        $confirmation = $this->option('confirm');

        if ($backupOption === null && $confirmation === null) {
            $this->info('Pratinjau saja: tidak ada data yang diubah.');
            $this->line('Buat dan verifikasi backup database terlebih dahulu, lalu jalankan ulang dengan --backup dan --confirm=RESET-BERASMART.');

            return self::SUCCESS;
        }

        if (! is_string($backupOption) || trim($backupOption) === '') {
            $this->error('Eksekusi reset memerlukan path file backup yang sudah dibuat terlebih dahulu.');

            return self::FAILURE;
        }

        if ($confirmation !== self::CONFIRMATION_PHRASE) {
            $this->error('Frasa konfirmasi tidak cocok. Tidak ada data yang diubah.');

            return self::FAILURE;
        }

        $backupPath = $this->resolveBackupPath($backupOption);

        if ($backupPath === null) {
            $this->error('File backup harus ada, dapat dibaca, tidak kosong, dan berada di luar direktori public. Tidak ada data yang diubah.');

            return self::FAILURE;
        }

        $backupHash = hash_file('sha256', $backupPath);

        if ($backupHash === false) {
            $this->error('File backup tidak dapat diverifikasi. Tidak ada data yang diubah.');

            return self::FAILURE;
        }

        $this->line('Backup yang ditunjuk: '.$backupPath);
        $this->line('SHA-256 backup: '.$backupHash);

        /** @var array<string, int> $deletedCounts */
        $deletedCounts = DB::transaction(function (): array {
            $deletedCounts = [];
            $deletedCounts['notifikasi_pesanan'] = DB::table('notifications')
                ->whereIn('type', self::ORDER_NOTIFICATION_TYPES)
                ->delete();
            $deletedCounts['pesanan_items'] = DB::table('pesanan_items')->delete();
            $deletedCounts['pesanans'] = DB::table('pesanans')->delete();
            $deletedCounts['transaksi_penjualans'] = DB::table('transaksi_penjualans')->delete();
            $deletedCounts['pergerakan_stoks'] = DB::table('pergerakan_stoks')->delete();
            $deletedCounts['stok_masuks'] = DB::table('stok_masuks')->delete();
            $deletedCounts['produk'] = DB::table('produk')->delete();

            return $deletedCounts;
        });

        $this->info('Data operasional berhasil dihapus dalam satu transaksi database.');
        $this->displayCounts($deletedCounts);

        $remainingCounts = $this->operationalRecordCounts();

        if (array_sum($remainingCounts) > 0) {
            $this->error('Reset selesai tetapi masih ada data operasional. Hentikan input operasional dan periksa database sebelum melanjutkan.');
            $this->displayCounts($remainingCounts);

            return self::FAILURE;
        }

        $this->info('Verifikasi berhasil: semua tabel operasional yang ditargetkan kosong. Akun dan notifikasi non-pesanan tidak diubah.');

        return self::SUCCESS;
    }

    private function displayDatabaseTarget(): void
    {
        $connection = DB::connection();
        $this->line('Target database: '.$connection->getName().' / '.$connection->getDatabaseName());
    }

    /**
     * @param  array<string, int>  $counts
     */
    private function displayCounts(array $counts): void
    {
        $rows = [];

        foreach ($counts as $table => $count) {
            $rows[] = [$table, $count];
        }

        $this->table(['Data operasional', 'Jumlah'], $rows);
    }

    /**
     * @return array<string, int>
     */
    private function operationalRecordCounts(): array
    {
        return [
            'notifikasi_pesanan' => DB::table('notifications')
                ->whereIn('type', self::ORDER_NOTIFICATION_TYPES)
                ->count(),
            'pesanan_items' => DB::table('pesanan_items')->count(),
            'pesanans' => DB::table('pesanans')->count(),
            'transaksi_penjualans' => DB::table('transaksi_penjualans')->count(),
            'pergerakan_stoks' => DB::table('pergerakan_stoks')->count(),
            'stok_masuks' => DB::table('stok_masuks')->count(),
            'produk' => DB::table('produk')->count(),
        ];
    }

    private function resolveBackupPath(string $backupPath): ?string
    {
        $resolvedPath = realpath($backupPath);
        $backupSize = $resolvedPath === false ? false : filesize($resolvedPath);

        if (
            $resolvedPath === false
            || ! is_file($resolvedPath)
            || ! is_readable($resolvedPath)
            || $backupSize === false
            || $backupSize === 0
        ) {
            return null;
        }

        $publicPath = realpath(public_path());

        if ($publicPath !== false) {
            $publicPathPrefix = rtrim($publicPath, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;

            if (str_starts_with($resolvedPath, $publicPathPrefix)) {
                return null;
            }
        }

        return $resolvedPath;
    }
}
