<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'created_at',
    ];

    protected $casts = [
        'harga' => 'integer',
        'stok'  => 'integer',
    ];
}
