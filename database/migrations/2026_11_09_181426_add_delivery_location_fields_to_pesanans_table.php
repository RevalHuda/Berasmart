<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->text('alamat_pengiriman')->nullable();
            $table->decimal('latitude_pengiriman', 10, 7)->nullable();
            $table->decimal('longitude_pengiriman', 10, 7)->nullable();
            $table->decimal('jarak_pengiriman_meter', 12, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropColumn([
                'alamat_pengiriman',
                'latitude_pengiriman',
                'longitude_pengiriman',
                'jarak_pengiriman_meter',
            ]);
        });
    }
};
