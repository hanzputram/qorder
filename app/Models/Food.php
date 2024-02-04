<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'deskripsi', 'stock', 'price', 'picture'];
    protected $table = "foods";

    // public function carts()
    // {
    //     return $this->belongsToMany(Cart::class, 'cart_items')->withPivot('quantity');
    // }
}
