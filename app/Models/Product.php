<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $table = 'products';

    protected $fillable = [
        'kategori_id',
        'nama_produk',
        'harga_produk',
        'stok'
    ];

    public function Kategori() {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
