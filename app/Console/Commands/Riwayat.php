<?php

namespace App\Console\Commands;

use App\Models\Cart;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class Riwayat extends Command
{
    protected $signature = 'orders:expire';
    protected $description = 'Move expired orders to riwayat status';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        // Update orders to 'riwayat' if they are expired
        $expiredOrdersCount = Pesanan::whereIn('status_pemesanan', ['selesai'])
            ->where('created_at', '<=', Carbon::now()->subMinutes(5))
            ->update(['status_pemesanan' => 'riwayat']);

        $riwayatBatal = Pesanan::whereIn('status_pemesanan', ['batal'])
            ->where('created_at', '<=', Carbon::now()->subMinutes(5))
            ->update(['status_pemesanan' => 'riwayat-batal']);

        $cartExpired = Cart::whereIn('status', ['batal'])
            ->where('updated_at', '<=', Carbon::now()->subMinutes(1))
            ->update(['status' => 'riwayat']);
    }
}
