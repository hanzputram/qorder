<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'meja_id',
        'status_pembayaran',
        'status_pemesanan',
        'catatan'
    ];

    public function Detail() // Updated method name to details
    {
        return $this->hasMany(PesananDetail::class, 'pesanan_id', 'id');
    }
}
