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
        'id_meja',
        'food_id'
    ];

    public function foods()
    {
        return $this->belongsToMany(Food::class, 'cart_items')->withPivot('quantity');
    }

    public function meja()
    {
        return $this->belongsTo(Meja::class);
    }
}
