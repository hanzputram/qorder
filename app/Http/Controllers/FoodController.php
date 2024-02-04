<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Models\Meja;
use Illuminate\Http\Request;

class FoodController extends Controller
{

    public function create()
    {
        return view('create-produk'); // Sesuaikan dengan nama view yang benar
    }

    public function mejaView()
    {
        $meja = Meja::latest()->get();

        return view('create-meja', compact('meja')); // Sesuaikan dengan nama view yang benar
    }
    

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'deskripsi' => 'required|string',
            'stock' => 'required|integer', // Sesuaikan dengan nama elemen formulir yang benar
            'price' => 'required|numeric',
            'picture' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Sesuaikan dengan nama elemen formulir yang benar
        ]);
        
        $picturePath = null;
        
        if ($request->hasFile('picture')) {
            $picture = $request->file('picture');
            $pictureName = time() . '.' . $picture->getClientOriginalExtension();
            
            // Coba gunakan move_uploaded_file
            if (move_uploaded_file($picture->getPathname(), public_path('storage/pictures/' . $pictureName))) {
                $picturePath = 'storage/pictures/' . $pictureName;
            } else {
                // Gagal memindahkan file
                // Tambahkan log atau pesan kesalahan jika diperlukan
            }
        }
        // dd($request->all());
        

        Food::create([
            'name' => $request->name,
            'deskripsi' => $request->deskripsi,
            'stock' => $request->stock, // Sesuaikan dengan nama kolom yang benar pada tabel
            'price' => $request->price,
            'picture' => $picturePath,
        ]);

        return redirect('/products/create')->with('success', 'Product created successfully.');
    }

    public function meja(Request $request)
    {
        $request->validate([
            'nomor_meja' => 'required|integer'
        ]);
        // dd($request->all());
        

        Meja::create([
            'nomor_meja' => $request->nomor_meja,
        ]);

        return redirect('/mejaView')->with('success', 'Meja created successfully.');
    }
}
