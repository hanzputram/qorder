<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Food;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $food = Food::findOrFail($id);

        // Hapus file gambar terkait jika ada
        if ($food->picture) {
            $picturePath = public_path($food->picture);

            if (file_exists($picturePath)) {
                unlink($picturePath);
            }
        }

        // Hapus record dari database
        $food->delete();

        return redirect()->route('add.stock')->with('success', 'Food deleted successfully.');
    }

    public function stock()
    {
        $foods = Food::all();
        return view('add-stock', compact('foods'));
    }

    public function addStock(Request $request, $foodId)
    {
        // Validasi request jika diperlukan
        // dd($request->all());
        $request->validate([
            'stock' => 'required|integer|min:1', // Sesuaikan dengan aturan validasi Anda
            'price' => 'required|numeric', // Sesuaikan dengan aturan validasi Anda
        ]);

        // Temukan produk berdasarkan $foodId
        $food = Food::find($foodId);
        
        if (!$food) {
            return redirect()->route('admin.foods.index')->with('error', 'Produk tidak ditemukan.');
        }
        
        // Tambahkan stok produk
        $quantityToAdd = $request->input('stock');
        $food->stock = $quantityToAdd; // Tambahkan ke stok yang sudah ada
        $food->save();    

        // Tambahkan harga produk
        $priceToAdd = $request->input('price');
        $food->price = $priceToAdd;
        $food->save();

        // Redirect kembali ke halaman produk dengan pesan sukses
        return redirect()->route('add.stock')->with('success', 'Stok produk berhasil ditambahkan.');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        // Lakukan pencarian dengan menggunakan query
        $foods = Food::where('name', 'like', '%' . $query . '%')
            ->orWhere('stock', 'like', '%' . $query . '%')
            ->orWhere('price', 'like', '%' . $query . '%')
            ->get();

            return view('add-stock', compact('foods'));
    }
}

