<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $fillable = [
        'user_id',
        'kode_pesanan',
        'checkout_key',
        'total_harga',
        'status',
        'catatan',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'payment_type',
        'payment_status',
        'payment_url',
        'paid_at',
        'alamat_pengiriman',
        'latitude_pengiriman',
        'longitude_pengiriman',
        'jarak_pengiriman_meter',
    ];

    protected function casts(): array
    {
        return [
            'total_harga' => 'decimal:2',
            'latitude_pengiriman' => 'decimal:7',
            'longitude_pengiriman' => 'decimal:7',
            'jarak_pengiriman_meter' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PesananItem::class);
    }
}
