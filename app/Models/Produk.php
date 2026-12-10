<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Produk: mewakili satu baris pada tabel produks.
 * Author: <Salsabila> | Versi 1.0 | <11 Desember 2026> </tanggal>
 */

class Produk extends Model
{
    protected $fillable = ['nama', 'kategori', 'harga', 'diskon', 'stok', 'tersedia'];

    protected $casts = [
        'harga' => 'integer',
        'diskon' => 'integer',
        'stok' => 'integer',
        'tersedia' => 'boolean',
    ];
}
