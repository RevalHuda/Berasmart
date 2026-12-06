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
            $table->string('midtrans_order_id', 100)
                ->nullable()
                ->unique();

            $table->string('midtrans_transaction_id', 100)
                ->nullable();

            $table->string('payment_type', 50)
                ->nullable();

            $table->string('payment_status', 50)
                ->nullable();

            $table->text('payment_url')
                ->nullable();

            $table->timestamp('paid_at')
                ->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropUnique(['midtrans_order_id']);

            $table->dropColumn([
                'midtrans_order_id',
                'midtrans_transaction_id',
                'payment_type',
                'payment_status',
                'payment_url',
                'paid_at',
            ]);
        });
    }
};
