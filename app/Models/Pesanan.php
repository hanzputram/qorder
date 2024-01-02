<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $fillable = ['cart_id','totalPrice'];

    protected $table = 'data_pesanan';

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }
}
