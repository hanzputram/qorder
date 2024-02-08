<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Food;
use App\Models\Meja;
use App\Models\Cart;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use Illuminate\Support\Facades\Log;

class CustPageController extends Controller
{
    public function index($mejaId)
    {
        $mejas = Meja::where('nomor_meja', $mejaId)->first();
        if (!isset($mejas)) {
            return abort(404, "MEJA TIDAK TERSEDIA");
        }
        $foods = Food::all();
        return view('CustPage', [
            'foods' => $foods,
            'mejas' => $mejas,
            'mejaId' => $mejaId
        ]);
    }

    public function detail($mejaId, $foodId)
    {
        $mejas = Meja::where('nomor_meja', $mejaId)->first();
        if (!isset($mejas)) {
            return abort(404, "MEJA TIDAK TERSEDIA");
        }



        $food = Food::where('id', $foodId)->first();
        return view('detail-makanan', [
            'food' => $food,
            'mejas' => $mejas,
            'mejaId' => $mejaId
        ]);
    }


    public function cart(Request $request, $mejaId)
    {
        $dataCart = Cart::where('meja_id', $mejaId)
            ->where('status', '!=',  'expired')->get();
        $TOTAL_PRICE = 0;
        foreach ($dataCart as $item) {
            if ($item['status'] == 'pending') {
                $TOTAL_PRICE = $TOTAL_PRICE + ($item->Foods->price * $item->quantity);
            }
        }
        $cartJson = json_decode($dataCart);

        return view('cart', [
            'carts' => $dataCart,
            'meja_id' => $mejaId,
            'total_price' =>  (int) $TOTAL_PRICE,
        ]);
    }



    public function addToCart(Request $request, $foodId)
    {
        $food = Food::where('id', $foodId)->first();
        if (!isset($food)) {
            return redirect()->route('qorder', ['id' => $request->meja_id])->with('error', 'Food not found.');
        }
        $req = $request->all();
        $dataCartItem = Cart::where([
            'food_id' => $req['food_id'],
            'meja_id' => $req['meja_id'],
            'status' => 'pending'
        ])->first();


        if (isset($dataCartItem) && $dataCartItem['status'] != 'selesai' && $dataCartItem['status'] != 'process') {
            $dataCartItem->quantity =  $dataCartItem->quantity + 1;
            if ($food->stock <= $dataCartItem->quantity) {
                $dataCartItem->quantity =  $dataCartItem->quantity - 1;
            }
            $dataCartItem->save();
        } else {
            Cart::create([
                'meja_id' => $req['meja_id'],
                'food_id' => $req['food_id'],
                'status' => 'pending'
            ]);
        }
        return redirect()->route('cart', ['meja_id' => $req['meja_id']]);
    }

    public function remove(Request $request, $food_id)
    {
        $cart = Cart::find($food_id);
        $req = $request->all();
        if (!isset($cart)) {
            return redirect()->route('cart', ['meja_id' => $req['meja_id']]);
        }
        if ($cart->delete()) return redirect()->route('cart', $req['meja_id'])->with('success', 'Item In Cart Has Been Deleted !!!');
    }


    public function qtyupdate(Request $request, $id)
    {
        $action = $request->input('action');
        $mejaId = $request->input('mejaId');

        $cart = Cart::find($id);
        if (!isset($cart)) {
            return redirect()->route('cart', ['meja_id' => $mejaId]);
        }

        if ($cart->quantity >= $cart->Foods->stock) {
            $cart->quantity = $cart->Foods->stock;
            $cart->save();
            toastr()->error('Stock Product Kurang Tidak Bisa Memenuhi Quantity', "PERINGATAN");
            return redirect()->route('cart', ['meja_id' => $mejaId]);
        }

        if ($action == 'increase') {
            $cart->quantity = $cart->quantity + 1;
            $cart->save();
        }

        if ($action == 'decrease') {
            if ($cart->quantity <= 1) {
                $cart->delete();
                return redirect()->route('cart', ['meja_id' => $mejaId])->with('success', 'Cart updated successfully.');
            }
            $cart->quantity = $cart->quantity - 1;
            $cart->save();
        }



        if (!$cart) {
            return redirect()->route('cart', ['meja_id' => $mejaId])->with('error', 'Food not found.');
        }

        return redirect()->route('cart', ['meja_id' => $mejaId])->with('success', 'Cart updated successfully.');
    }


    public function pesananSet(Request $request)
    {
        $req['cart'] = json_decode($request['cart'][0], true);

        $pesanan = Pesanan::create([
            'meja_id' => $request['meja_id'],
            'status_pemesanan' => 'process',
            'status_pembayaran' => $request['status_pembayaran'],
        ]);

        foreach ($req['cart'] as $item) {
            if ($item['status'] != 'process' && $item['status'] != 'selesai') {
                $cart = Cart::find($item['id']);

                PesananDetail::create([
                    'cart_id' => $item['id'],
                    'pesanan_id' => $pesanan['id']
                ]);

                $food = Food::find($item['foods']['id']);

                $food->stock = $food->stock - $item['quantity'];
                $cart->status = 'process';
                $food->save();
                $cart->save();
            }
        }

        return response()->json(['success' => true, 200]);
    }
}
