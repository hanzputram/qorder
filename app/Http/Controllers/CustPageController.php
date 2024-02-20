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

        // Retrieve cart items for the given meja_id with 'active' status
        $cartItems = Cart::where('meja_id', $mejaId)->where('status', 'pending')->get();

        // Calculate the total quantity of items in the cart
        $cartItemCount = $cartItems->sum('quantity');

        $FilterMakanan = Food::where('price');

        $foods = Food::all();
        return view('CustPage', [
            'foods' => $foods,
            'mejas' => $mejas,
            'FilterMakanan' => $FilterMakanan,
            'mejaId' => $mejaId,
            'cartItemCount' => $cartItemCount // Pass the cart count to the view
        ]);
    }


    public function detail($mejaId, $foodId)
    {
        $mejas = Meja::where('nomor_meja', $mejaId)->first();
        if (!$mejas) {
            return abort(404, "MEJA TIDAK TERSEDIA");
        }

        // Fetch the specific food item based on the food ID
        $food = Food::find($foodId);

        if (!$food) {
            return abort(404, "MAKANAN TIDAK DITEMUKAN");
        }

        $initialQuantity = 1;

        // Retrieve cart items for the given meja_id with 'active' status
        $cartItems = Cart::where('meja_id', $mejaId)->where('status', 'pending')->get();

        // Calculate the total quantity of items in the cart
        $cartItemCount = $cartItems->sum('quantity');

        return view('detail-makanan', [
            'food' => $food,
            'initialQuantity' => $initialQuantity,
            'mejas' => $mejas,
            'mejaId' => $mejaId,
            'cartItemCount' => $cartItemCount // Pass the cart count to the view
        ]);
    }



    public function cart(Request $request, $mejaId)
    {
        $dataCart = Cart::where('meja_id', $mejaId)
            ->whereIn('status', ['pending', 'process', 'batal'])
            ->get();

        $TOTAL_PRICE = 0;
        foreach ($dataCart as $item) {
            if ($item['status'] == 'pending') {
                $TOTAL_PRICE = $TOTAL_PRICE + ($item->Foods->price * $item->quantity);
            }
        }
        $cartJson = json_decode($dataCart);

        $cartItems = Cart::where('meja_id', $mejaId)->where('status', 'pending')->get();

        // $catatan = Pesanan::whereIn('catatan', 'status_pemsesanan', 'batal');

        // Calculate the total quantity of items in the cart
        $cartItemCount = $cartItems->sum('quantity');



        return view('cart', [
            'carts' => $dataCart,
            'meja_id' => $mejaId,
            'cartItemCount' => $cartItemCount,
            // 'catatan' => $catatan,
            'total_price' =>  (int) $TOTAL_PRICE,
        ]);
    }

    public function addToCart(Request $request, $foodId)
    {
        // Retrieve the food item
        $food = Food::find($foodId);

        // Check if the food item exists
        if (!$food) {
            return redirect()->route('qorder', ['id' => $request->meja_id])->with('error', 'Food not found.');
        }

        // Retrieve the table/meja id from the request
        $mejaId = $request->meja_id;

        // Find the corresponding cart item for the food and table
        $cartItem = Cart::where('meja_id', $mejaId)
            ->where('food_id', $foodId)
            ->where('status', 'pending')
            ->first();

        // If the cart item exists, update its quantity
        if ($cartItem) {
            // Increment the quantity
            $cartItem->quantity++;

            // Check if the quantity exceeds the stock
            if ($cartItem->quantity > $food->stock) {
                // If so, decrement the quantity back
                $cartItem->quantity--;

                // Display an error message
                toastr()->error('Stock Product Kurang Tidak Bisa Memenuhi Quantity', "PERINGATAN");
            } else {
                // Save the updated cart item
                $cartItem->save();
            }
        } else {
            // If the cart item doesn't exist, create a new one
            Cart::create([
                'meja_id' => $mejaId,
                'food_id' => $foodId,
                'status' => 'pending',
                'quantity' => 1, // Start with quantity 1
            ]);
        }

        // Redirect to the cart page
        return redirect()->route('cart', ['meja_id' => $mejaId]);
    }


    public function remove(Request $request, $food_id)
    {
        $cart = Cart::find($food_id);
        $req = $request->all();
        if (!isset($cart)) {
            return redirect()->route('cart', ['meja_id' => $req['meja_id']]);
        }
        if ($cart->delete()) return redirect()->route('cart', $req['meja_id'])->with('success', 'Makanan Berhasil Dihapus');
    }

    public function cBatal(Request $request)
    {
        $pesanan_id = $request->input('pesanan_id');
        $req = $request->all();
        // dd($req);

        $pesanan = Pesanan::where('id', $pesanan_id)->first();
        $details = $pesanan->Detail()->with('cart.foods')->get();
        foreach ($details as $detail) {
            $cart = $detail->cart;

            $foods = $cart->foods;


            $foods->stock += $cart->quantity;

            // Save the changes to the food item
            $foods->save();
            $cart->delete();
        }


        $pesanan->delete();

        return redirect()->route('cart', $req['meja_id'])->with('success', 'Barang dibatalkan');
    }

    public function qtyupdate(Request $request, $id)
    {
        $action = $request->input('action');
        $mejaId = $request->input('mejaId');

        $cart = Cart::find($id);
        if (!$cart) {
            return redirect()->route('cart', ['meja_id' => $mejaId])->with('error', 'Cart item not found.');
        }

        if ($action == 'increase') {
            if ($cart->quantity < $cart->Foods->stock) {
                $cart->quantity++;
                $cart->save();
            } else {
                toastr()->error('The stock quantity has been reached.', 'Warning');
                return redirect()->route('cart', ['meja_id' => $mejaId]);
            }
        }

        if ($action == 'decrease') {
            if ($cart->quantity > 1) {
                $cart->quantity--;
                $cart->save();
            } else {
                $cart->delete();
            }
        }

        return redirect()->route('cart', ['meja_id' => $mejaId])->with('success', 'Cart updated successfully.');
    }



    public function pesananSet(Request $request)
    {
        Log::info($request->input('status_pembayaran'));
        $req['cart'] = json_decode($request->input('cart')[0], true);

        $pesanan = Pesanan::create([
            'meja_id' => $request->input('meja_id'),
            'status_pemesanan' => 'process',
            'catatan' => $request->input('catatan'),
            'status_pembayaran' => $request->input('status_pembayaran'),
        ]);

        foreach ($req['cart'] as $item) {
            if ($item['status'] != 'process' && $item['status'] != 'selesai') {
                $cart = Cart::find($item['id']);

                PesananDetail::create([
                    'cart_id' => $item['id'],
                    'pesanan_id' => $pesanan->id // Access the id directly from the model instance
                ]);

                $food = Food::find($item['foods']['id']);

                $food->stock = $food->stock - $item['quantity'];
                $cart->status = 'process';
                $food->save();
                $cart->save();
            }
        }

        return response()->json(['success' => true], 200);
    }
}
