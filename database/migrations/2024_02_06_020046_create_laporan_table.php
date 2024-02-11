<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        // Laporan Migration
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meja_id')->references('id')->on('meja')->onDelete('cascade');
            $table->foreignId('pesanan_id')->references('id')->on('pesanans')->onDelete('cascade');
            $table->foreignId('cart_id')->references('id')->on('cart')->onDelete('cascade');
            $table->enum('status_pemesanan', ['selesai', 'process', 'expired', 'riwayat']);
            $table->enum('status_pembayaran', ['cash', 'online']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
