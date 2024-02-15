<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Food;
use App\Models\Laporan;
use App\Models\Meja;
use App\Models\Pesanan;
use Illuminate\Support\Carbon;

class AdminController extends Controller
{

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
        $request->validate([
            'name' => 'required|string',
            'stock' => 'required|integer|min:1', 
            'price' => 'required|numeric',
        ]);
        // dd($request->all());

        // Temukan produk berdasarkan $foodId
        $food = Food::find($foodId);

        if (!$food) {
            return redirect()->route('admin.foods.index')->with('error', 'Produk tidak ditemukan.');
        }

        // Tambahkan stok produk
        $nameToAdd = $request->input('name');
        $food->name = $nameToAdd; //
        $food->save();

        $deskripsiToAdd = $request->input('deskripsi');
        $food->deskripsi = $deskripsiToAdd; //
        $food->save();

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

    public function processCashPayment(Request $request)
    {
        // Ambil data cart dari query parameter
        $cartData = json_decode($request->input('cartData'), true);

        return redirect()->route('dashboard')->with('success', 'Cash payment processed successfully.');
    }

    public function dashboard()
    {
        // Retrieve all Pesanans with their related Carts and Foods
        $pemesanan = Pesanan::with('Detail')
            ->whereNotIn('status_pemesanan', ['riwayat'])
            ->latest()
            ->get();

        return view('dashboard', [
            'pemesanan' => $pemesanan
        ]);
    }

    public function laporan(Request $request)
    {
        // Retrieve all Pesanans with their related Carts and Foods
        $laporanQuery = Pesanan::with('Detail')->whereNotIn('status_pemesanan', ['expired', 'process']);
        
        // Filter by date
        if ($request->has('date')) {
            $laporanQuery->whereDate('created_at', $request->date);
        }
    
        
        // Retrieve the orders for today
        $today = Carbon::today()->toDateString();
        $pesananHariIni = Pesanan::whereDate('created_at', $today)->get();
        
        // Retrieve the orders with applied filters
        $pemesanan = $laporanQuery->latest()->paginate(10);
        $meja = Meja::all();
        
        // Calculate total payments for each day
        $totalPembayaranPerDay = [];
        foreach ($pesananHariIni as $item) {
            $totalHariIni = 0;
            foreach ($item->Detail as $detail) {
                $totalHariIni += (int) $detail->Cart->Foods->price * (int) $detail->Cart->quantity;
            }
            $totalPembayaranPerDay[$item->created_at->toDateString()][] = $totalHariIni;
        }
        
        // Pass the variables to the view
        return view('laporan', compact('pemesanan', 'totalPembayaranPerDay', 'pesananHariIni', 'today', 'meja'));
    }
    
    
}
