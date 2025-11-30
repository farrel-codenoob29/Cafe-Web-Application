<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'deskripsi', 'harga', 'stok','gambar',];

    public function carts()
    {
        return $this->hasMany(Cart::class); // Relasi ke keranjang (jika perlu)
    }
}

