<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesananDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'pesanan_id',
        'cart_id'
    ];

    protected $with = ['Cart'];

    public function Cart()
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
