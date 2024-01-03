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
        $cartItems = Cart::with('foods')->where('id_meja', $mejaId)->get();
        $mejaId = $mejaId;

        $totalPrice = collect($cartItems)->sum(function ($cartItem) {
            return collect($cartItem['foods'])->sum(function ($food) {
                return $food['pivot']['quantity'] * $food['price'];
            });
        });
        return view('cart', compact('cartItems', 'totalPrice', 'mejaId'));
    }



    public function addToCart(Request $request, $foodId)
    {
        $food = Food::find($foodId);

        if (!$food) {
            return redirect()->route('qorder')->with('error', 'Food not found.');
        }

        $mejaId = $request->mejaId;

        // Retrieve or create a cart for the specified mejaId
        $cart = Cart::firstOrCreate(['id_meja' => $mejaId]);

        // Check if the food is already in the cart
        $cartItem = $cart->foods()->find($foodId);

        if ($cartItem) {
            // If the food is already in the cart, increment the quantity
            $cart->foods()->updateExistingPivot($foodId, ['quantity' => $cartItem->pivot->quantity + 1]);
        } else {
            // If the food is not in the cart, attach it with quantity 1
            $cart->foods()->attach($foodId, ['quantity' => 1]);
        }

        if ($cartItem && $cartItem->pivot->quantity >= $food->stock) {
            return back()->with('error', 'Maximum stock reached');
        }

        return redirect()->route('qorder', $mejaId)->with('success', 'Food added to cart successfully.');
    }

    public function remove(Request $request)
    {
        $foodId = $request->input('foodId');
        $mejaId = $request->input('mejaId');

        // Assuming you have a Cart model with a "foods" relationship, fetch the cart item from the database
        $cartItem = Cart::where('id_meja', $mejaId)
            ->whereHas('foods', function ($query) use ($foodId) {
                $query->where('food_id', $foodId);
            })
            ->first();

        if ($cartItem) {
            // Remove the item from the "cart_food" pivot table
            $cartItem->foods()->detach($foodId);

            // Optional: If you want to delete the cart item when it has no associated foods
            if ($cartItem->foods->isEmpty()) {
                $cartItem->delete();
            }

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

        // Assuming you have a Cart model
        $cart = Cart::where('id_meja', $mejaId)->first();

        if ($cart) {
            // Get the specific food item from the cart
            $cartItem = $cart->foods()->where('food_id', $foodId)->first();

            if ($cartItem) {
                // Check if the action is an increase or decrease
                if ($action == 'increase') {
                    // Check if increasing the quantity will exceed the stock
                    if ($cartItem->pivot->quantity < $food->stock) {
                        // Increase the quantity
                        $cartItem->pivot->quantity += 1;
                    } else {
                        return redirect()->route('cart', $mejaId)->with('error', 'Maximum stock reached.');
                    }
                } elseif ($action == 'decrease' && $cartItem->pivot->quantity > 1) {
                    // Decrease the quantity (minimum 1)
                    $cartItem->pivot->quantity -= 1;
                }

                // Save the changes to the pivot table
                $cartItem->pivot->save();
            }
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
