<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $fillable = [
        'meja_id',
        'status_pemesanan',
        'status_pembayaran',
        'pesanan_id',
        'cart_id'
    ];

    protected $table = "laporan";

    public function Detail()
    {
        return $this->hasMany(PesananDetail::class, 'pesanan_id', 'id');
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}
