<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PergerakanStok extends Model
{
    public const TYPE_INITIAL = 'saldo_awal';

    public const TYPE_ACTIVATION_BALANCE = 'saldo_saat_aktivasi';

    public const TYPE_ADJUSTMENT = 'penyesuaian';

    public const TYPE_STOCK_IN = 'barang_masuk';

    public const TYPE_CASHIER_SALE = 'penjualan_kasir';

    public const TYPE_CHECKOUT = 'checkout_pelanggan';

    public const TYPE_ORDER_CANCELLATION = 'pembatalan_pesanan';

    protected $fillable = [
        'produk_id',
        'user_id',
        'jenis',
        'jumlah',
        'stok_sebelum',
        'stok_sesudah',
        'referensi_tipe',
        'referensi_id',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'stok_sebelum' => 'integer',
            'stok_sesudah' => 'integer',
        ];
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function labelJenis(): string
    {
        return match ($this->jenis) {
            self::TYPE_INITIAL => 'Stok awal produk',
            self::TYPE_ACTIVATION_BALANCE => 'Snapshot saldo saat aktivasi',
            self::TYPE_ADJUSTMENT => 'Penyesuaian stok',
            self::TYPE_STOCK_IN => 'Barang masuk',
            self::TYPE_CASHIER_SALE => 'Penjualan kasir',
            self::TYPE_CHECKOUT => 'Checkout pelanggan',
            self::TYPE_ORDER_CANCELLATION => 'Pembatalan pesanan',
            default => 'Perubahan stok',
        };
    }
}
