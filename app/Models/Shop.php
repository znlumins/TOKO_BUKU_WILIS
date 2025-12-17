<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    use HasFactory;
    
    protected $fillable = ['name', 'location', 'open_hours', 'rating', 'image'];

    // Relasi ke Buku (BANYAK)
    public function books()
    {
        return $this->belongsToMany(Book::class, 'book_shop');
    }
}