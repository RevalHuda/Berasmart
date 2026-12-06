<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiPenjualan extends Model
{
    protected $table = 'transaksi_penjualans';

    protected $fillable = [
        'kode_transaksi',
        'produk_id',
        'nama_pelanggan',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'uang_dibayar',
        'kembalian',
        'metode_pembayaran',
        'tanggal_transaksi',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_satuan' => 'decimal:2',
            'total_harga' => 'decimal:2',
            'uang_dibayar' => 'decimal:2',
            'kembalian' => 'decimal:2',
            'tanggal_transaksi' => 'datetime',
        ];
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}
