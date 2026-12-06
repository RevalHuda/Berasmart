<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_penjualans', function (Blueprint $table) {
            $table->id();

            $table->string('kode_transaksi', 30)->unique();

            $table->foreignId('produk_id')
                ->constrained('produk')
                ->restrictOnDelete();

            $table->string('nama_pelanggan', 150)->nullable();
            $table->unsignedInteger('jumlah');
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('total_harga', 14, 2);
            $table->decimal('uang_dibayar', 14, 2);
            $table->decimal('kembalian', 14, 2);
            $table->string('metode_pembayaran', 30);
            $table->dateTime('tanggal_transaksi');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_penjualans');
    }
};
