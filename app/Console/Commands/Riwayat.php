<?php

namespace App\Console\Commands;

use App\Models\Laporan;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use Carbon\Carbon;
use Illuminate\Console\Command;

class Riwayat extends Command
{
    protected $signature = 'orders:expire';
    protected $description = 'Move expired orders to Laporan table';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        // Retrieve orders older than 5 minutes and still active
        $expiredOrders = Pesanan::where('status_pemesanan', 'expired')
        ->where('created_at', '<=', Carbon::now()->subMinutes(5))
        ->get();    

        foreach ($expiredOrders as $order) {
            // Move the order and associated details to the Laporan table
            $this->moveOrderToLaporan($order);

            // Update the status of the order to 'riwayat'
            $order->update(['status_pemesanan' => 'riwayat']);
        }

        $this->info('Expired orders moved to Laporan table.');
    }

    // Function to move order and associated details to Laporan table
    private function moveOrderToLaporan($order)
    {
        // Create a new record in the Laporan table for the order
        $laporan = Laporan::create([
            'meja_id' => $order->meja_id,
            'pesanan_id' => $order->id, // Assuming pesanan_id is the primary key of Pesanan
            'cart_id' => $order->cart_id,
            'status_pembayaran' => $order->status_pembayaran,
            'status_pemesanan' => $order->status_pemesanan,
            'expired_at' => Carbon::now(),
        ]);

        // Move associated details to the Laporan table
        foreach ($order->details as $detail) {
            $laporan->details()->create([
                'product_id' => $detail->product_id,
                'quantity' => $detail->quantity,
                // Add more fields as necessary
            ]);
        }
    }
}
