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

    public function food()
    {
        return $this->belongsTo(Food::class);
    }
    
    public function meja()
    {
        return $this->belongsTo(Meja::class);
    }
}
