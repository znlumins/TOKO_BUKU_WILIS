<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    
    // shop_id dihapus dari fillable
    protected $fillable = ['title', 'author', 'description', 'price', 'image'];

    // Relasi ke Toko (BANYAK)
    public function shops()
    {
        return $this->belongsToMany(Shop::class, 'book_shop');
    }
}