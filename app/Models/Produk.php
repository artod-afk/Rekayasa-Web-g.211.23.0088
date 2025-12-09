<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = ['kategori_id', 'nama_produk', 'harga'];

    public function kategori()
    {
        return $this->belongTo(Kategori::class, 'kategori_id');
    }
}
