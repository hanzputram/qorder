<?php

namespace App\Console\Commands;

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
        $expiredOrdersCount = Pesanan::where('status_pemesanan', 'expired')
            ->where('created_at', '<=', Carbon::now()->subMinutes(5))
            ->update(['status_pemesanan' => 'riwayat']);

        Log::info($expiredOrdersCount . ' expired orders updated to riwayat status.');
    }
}
