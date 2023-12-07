<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Food;
use App\Models\Order;

class CustPageController extends Controller
{
    public function index()
    {
        $foods = Food::all();
        return view('CustPage', compact('foods'));
    }


    public function cart(Request $request)
    {

        $cart = $request->session()->get('cart', []);

        $totalPrice = array_sum(array_column($cart, 'price'));

        return view('cart', compact('cart', 'totalPrice'));
    }

    public function addToCart(Request $request, $foodId)
    {
        $food = Food::find($foodId);

        if (!$food) {
            return redirect()->route('qorder')->with('error', 'Food not found.');
        }

        // Ambil keranjang dari sesi
        $cart = $request->session()->get('cart', []);

        // Periksa apakah item sudah ada di keranjang
        $foodIndex = array_search($foodId, array_column($cart, 'id'));

        if ($foodIndex !== false) {
            // Barang sudah ada, tambahkan quantity
            $cart[$foodIndex]['stock'] += 1;
        } else {
            // Barang belum ada, tambahkan ke dalam keranjang
            $newItem = [
                'id' => $food->id,
                'name' => $food->name,
                'price' => $food->price,
                'stock' => 1, // Set stock ke 1 saat menambahkan barang baru
            ];

            $cart[] = $newItem;
        }

        // Simpan kembali keranjang ke dalam sesi
        $request->session()->put('cart', $cart);

        return redirect()->route('qorder')->with('success', 'Food added to cart successfully.');
    }

    public function remove(Request $request)
    {
        $foodId = $request->input('foodId');

        $cart = $request->session()->get('cart', []);

        $foodIndex = array_search($foodId, array_column($cart, 'id'));

        if ($foodIndex !== false) {
            // Hapus item dari keranjang
            unset($cart[$foodIndex]);

            // Reindex array untuk menghindari indeks yang terlewat
            $cart = array_values($cart);

            // Simpan kembali sesi keranjang
            $request->session()->put('cart', $cart);
        }

        return redirect()->route('cart')->with('error', 'Food not found.');
    }

    public function qtyupdate(Request $request, $foodId)
    {
        $action = $request->input('action');

        $food = Food::find($foodId);

        if (!$food) {
            return redirect()->route('qorder')->with('error', 'Food not found.');
        }

        $cart = $request->session()->get('cart', []);

        $foodIndex = array_search($foodId, array_column($cart, 'id'));

        if ($foodIndex !== false) {
            // Periksa apakah aksi adalah penambahan atau pengurangan
            if ($action == 'increase') {
                // Cek apakah penambahan quantity akan melebihi stok
                if ($cart[$foodIndex]['stock'] < $food->stock) {
                    // Tambahkan quantity
                    $cart[$foodIndex]['stock'] += 1;
                } else {
                    return redirect()->route('cart')->with('error', 'Maximum stock reached.');
                }
            } elseif ($action == 'decrease' && $cart[$foodIndex]['stock'] > 1) {
                // Kurangi quantity (minimal 1)
                $cart[$foodIndex]['stock'] -= 1;
            }

            // Update harga sesuai dengan quantity yang diubah
            $cart[$foodIndex]['price'] = $food->price * $cart[$foodIndex]['stock'];

            // Simpan kembali sesi keranjang
            $request->session()->put('cart', $cart);
        }

        return redirect()->route('cart')->with('success', 'Cart updated successfully.');
    }
}
