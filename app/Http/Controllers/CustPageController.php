<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Food;
use App\Models\Order;
use App\Models\Meja;
use App\Models\Cart;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Log;

class CustPageController extends Controller
{
    public function index($mejaId)
    {
        $mejas = Meja::where('id', $mejaId)->firstOrFail();
        $foods = Food::all();
        $mejaId = $mejaId;
        return view('CustPage', compact('foods', 'mejas', 'mejaId'));
    }


    public function cart(Request $request, $mejaId)
    {
        $cartItems = Cart::with('food')->where('id_meja', $mejaId)->get();
        $mejaId = $mejaId;

        $totalPrice = $cartItems->sum(function ($cartItem) {
            return $cartItem->food->price * $cartItem->quantity;
        });

        return view('cart', compact('cartItems', 'totalPrice', 'mejaId'));
    }


    public function addToCart(Request $request, $foodId)
    {
        //dd($request->all());
        $food = Food::find($foodId);

        if (!$food) {
            return redirect()->route('qorder')->with('error', 'Food not found.');
        }

        // Ambil id meja dari request (saya asumsikan Anda menyimpan id meja pada request)
        $mejaId = $request->mejaId;

        // Periksa apakah item sudah ada di keranjang
        $cartItem = Cart::where('id_meja', $mejaId)->where('food_id', $foodId)->first();

        if ($cartItem && $cartItem->quantity >= $food->stock && $cartItem->quantity !== null) {
            return back()->with('error', 'Maximuk stock reached');
        }

        if ($cartItem) {
            // Barang sudah ada, tambahkan quantity
            $cartItem->quantity += 1;
            $cartItem->save();
        } else {
            // Barang belum ada, tambahkan ke dalam keranjang
            $newCartItem = new Cart([
                'id_meja' => $mejaId,
                'food_id' => $food->id,
                'quantity' => 1, // Set quantity ke 1 saat menambahkan barang baru
            ]);

            $newCartItem->save();
        }

        return redirect()->route('qorder', $mejaId)->with('success', 'Food added to cart successfully.');
    }

    public function remove(Request $request)
    {
        $foodId = $request->input('foodId');
        $mejaId = $request->input('mejaId');

        // Assuming you have a Cart model, fetch the cart item from the database
        $cartItem = Cart::where('id_meja', $mejaId)
            ->where('food_id', $foodId)
            ->first();

        if ($cartItem) {
            // Remove the item from the database
            $cartItem->delete();
            return redirect()->route('cart', $mejaId)->with('success', 'Food removed from cart successfully.');
        }

        return redirect()->route('cart', $mejaId)->with('error', 'Food not found in cart.');
    }

    public function qtyupdate(Request $request, $foodId)
    {
        $action = $request->input('action');

        $mejaId = $request->input('mejaId');

        $food = Food::find($foodId);

        if (!$food) {
            return redirect()->route('qorder')->with('error', 'Food not found.');
        }

        // Assuming you have a Cart model, fetch the cart item from the database
        $cartItem = Cart::where('id_meja', $mejaId)
            ->where('food_id', $foodId)
            ->first();

        if ($cartItem) {
            // Check if the action is an increase or decrease
            if ($action == 'increase') {
                // Check if increasing the quantity will exceed the stock
                if ($cartItem->quantity < $food->stock) {
                    // Increase the quantity
                    $cartItem->quantity += 1;
                } else {
                    return redirect()->route('cart', $mejaId)->with('error', 'Maximum stock reached.');
                }
            } elseif ($action == 'decrease' && $cartItem->quantity > 1) {
                // Decrease the quantity (minimum 1)
                $cartItem->quantity -= 1;
            }

            // Update the price based on the changed quantity
            //$cartItem->price = $food->price * $cartItem->quantity;

            // Save the changes to the database
            $cartItem->save();
        }

        return redirect()->route('cart', $mejaId)->with('success', 'Cart updated successfully.');
    }

    public function checkout(Request $request)
    {
        // Dapatkan metode pembayaran dari query string
        $paymentMethod = $request->query('method', 'cash');

        // Lakukan sesuatu berdasarkan metode pembayaran yang dipilih
        // Misalnya, menyimpan pesanan ke database atau mengarahkan ke halaman pembayaran

        return redirect()->route('payment');
    }

    public function getCartData()
    {
        // Ambil data keranjang dari database
        $cartItem = Cart::all(); // Sesuaikan dengan model dan struktur tabel Anda

        $totalPrice = $cartItem->sum(function ($cartItem) {
            return $cartItem->food->price * $cartItem->quantity;
        });

        $data['cartItem'] = $cartItem;
        $data['totalPrice'] = $totalPrice;

        return response()->json($data);
    }

    public function postCartData(Request $request)
    {

        Log::info("Tes loggg woy kartini");
        Log::info($request->all());
        // Validate the request data
        $request->validate([
            'cartData' => 'required|array',
            'cartData.totalPrice' => 'required|numeric',
        ]);

        $cartId = $request->cartData['cartItem'][0]['id'];

        // Create a new record in the pesanan table
        Pesanan::create([
            'cart_id' => $cartId,
            'totalPrice' => $request->input('cartData.totalPrice'),
        ]);

        return response()->json(['message' => 'Pesanan has been saved successfully.']);
    }
}
