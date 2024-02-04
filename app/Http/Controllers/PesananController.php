<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Cart;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function setStatus($id)
    {
        $data = Pesanan::where('id', $id)->with('Detail')->first();
        foreach ($data['Detail'] as $item) {
            $dataCart = Cart::where('id', $item['cart_id'])->first();
            $dataCart->status = 'selesai';
            $dataCart->save();
        }
        $data->status_pemesanan = 'selesai';
        $data->save();
        return redirect()->route('dashboard')->with('success', 'Makanan Diselesaikan');
    }
}
