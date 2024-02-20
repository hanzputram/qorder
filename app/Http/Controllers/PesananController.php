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
        return redirect()->route('pnow')->with('success', 'Makanan Diselesaikan');
    }

    public function setTerima($id)
    {
        $data = Pesanan::where('id', $id)->with('Detail')->first();
        foreach ($data['Detail'] as $item) {
            $dataCart = Cart::where('id', $item['cart_id'])->first();
            $dataCart->status = 'terima';
            $dataCart->save();
        }
        $data->status_pemesanan = 'terima';
        $data->save();
        return redirect()->route('dashboard')->with('success', 'Makanan Diterima');
    }

    public function setBatal($id)
    {
        $data = Pesanan::where('id', $id)->with('Detail')->first();
        foreach ($data['Detail'] as $item) {
            $dataCart = Cart::where('id', $item['cart_id'])->first();

            $dataCart->status = 'batal';
            $dataCart->save();
            // dd($data);
        }
        $data->status_pemesanan = 'batal';
        $data->save();
        $details = $data->Detail()->with('cart.foods')->get();
        foreach ($details as $detail) {
            $cart = $detail->cart;

            $foods = $cart->foods;


            $foods->stock += $cart->quantity;

            // Save the changes to the food item
            $foods->save();
            $cart->delete();
        }
        return redirect()->route('dashboard')->with('success', 'Makanan Dibatalkan  ');
    }
}
