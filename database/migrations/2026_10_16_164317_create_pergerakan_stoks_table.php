<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pergerakan_stoks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')
                ->constrained('produk')
                ->restrictOnDelete();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('jenis', 40);
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('stok_sebelum');
            $table->unsignedInteger('stok_sesudah');
            $table->string('referensi_tipe', 40)->nullable();
            $table->unsignedBigInteger('referensi_id')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index(['created_at', 'id']);
            $table->index(['referensi_tipe', 'referensi_id']);
        });

        DB::table('produk')
            ->where('stok', '>', 0)
            ->orderBy('id')
            ->chunkById(500, function ($produk) {
                $now = now();
                $pergerakan = [];

                foreach ($produk as $item) {
                    $pergerakan[] = [
                        'produk_id' => $item->id,
                        'user_id' => null,
                        'jenis' => 'saldo_saat_aktivasi',
                        'jumlah' => $item->stok,
                        'stok_sebelum' => 0,
                        'stok_sesudah' => $item->stok,
                        'referensi_tipe' => 'aktivasi_riwayat',
                        'referensi_id' => $item->id,
                        'keterangan' => 'Snapshot saldo saat riwayat stok diaktifkan; bukan saldo awal historis.',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                DB::table('pergerakan_stoks')->insert($pergerakan);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pergerakan_stoks');
    }
};
