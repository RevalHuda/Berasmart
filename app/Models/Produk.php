<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = [
        'nama_produk',
        'jenis_beras',
        'kualitas',
        'berat_kg',
        'harga',
        'stok',
        'deskripsi',
        'gambar',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'berat_kg' => 'integer',
        'stok' => 'integer',
    ];

    public function pesananItems(): HasMany
    {
        return $this->hasMany(PesananItem::class);
    }

    public function pergerakanStoks(): HasMany
    {
        return $this->hasMany(PergerakanStok::class, 'produk_id');
    }
}
