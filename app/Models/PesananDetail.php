<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesananDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'pesanan_id',
        'cart_id',
        'quantity' // Adding quantity to the fillable attributes
    ];

    protected $with = ['cart']; // Updated method name to cart

    public function cart() // Updated method name to cart
    {
        return $this->hasOne(Cart::class, 'id', 'cart_id');
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class);
    }
}
