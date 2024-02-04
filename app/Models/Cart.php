<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    protected $table = 'cart';
    protected $fillable = [
        'quantity',
        'meja_id',
        'food_id',
        'status'
    ];

    protected $with = ['Foods'];

    public function Foods()
    {
        return $this->hasOne(Food::class, 'id', 'food_id');
    }

    // public function meja()
    // {
    //     return $this->belongsTo(Meja::class);
    // }
}
