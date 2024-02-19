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
            ->whereIn('status_pemesanan', ['process', 'batal'])
            ->latest()
            ->get();


        return view('dashboard', [
            'pemesanan' => $pemesanan
        ]);
    }

    public function laporan(Request $request)
    {
        // Retrieve all Pesanans with their related Carts and Foods
        $laporanQuery = Pesanan::with('Detail')->whereNotIn('status_pemesanan', ['selesai', 'process']);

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


        $products = Food::all();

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
        return view('laporan', compact('pemesanan', 'totalPembayaranPerDay', 'pesananHariIni', 'products', 'today', 'meja'));
    }


    public function detailOrder()
    {
        $today = Carbon::today()->toDateString();

        // Orders for today with status 'selesai'
        $ordersTodaySuccess = Pesanan::whereDate('created_at', $today)
            ->whereIn('status_pemesanan', ['selesai', 'riwayat'])
            ->get();

        // Orders for this week with status 'selesai'
        $ordersThisWeekSuccess = Pesanan::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->whereIn('status_pemesanan', ['selesai', 'riwayat'])
            ->get();

        // Orders for this month with status 'selesai'
        $ordersThisMonthSuccess = Pesanan::whereMonth('created_at', now()->month)
            ->whereIn('status_pemesanan', ['selesai', 'riwayat'])
            ->get();

        $ordersTodayCancelled = Pesanan::whereDate('created_at', $today)
            ->whereIn('status_pemesanan', ['riwayat-batal'])
            ->get();

        $ordersThisWeekCancelled = Pesanan::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->whereIn('status_pemesanan', ['riwayat-batal'])
            ->get();

        $ordersThisMonthCancelled = Pesanan::whereMonth('created_at', now()->month)
            ->whereIn('status_pemesanan', ['riwayat-batal'])
            ->get();

        return view('detail-order', compact('today', 'ordersTodaySuccess', 'ordersThisWeekSuccess', 'ordersThisMonthSuccess', 'ordersTodayCancelled', 'ordersThisWeekCancelled', 'ordersThisMonthCancelled'));
    }



    public function detailMeja()
    {
        $MejaDetail = Meja::all();

        return view('detail-meja', compact('MejaDetail'));
    }

    public function detailUang()
    {
        $today = Carbon::today();

        // Calculate the start and end dates for the current week
        $startOfWeek = $today->startOfWeek()->toDateString();
        $endOfWeek = $today->endOfWeek()->toDateString();

        // Calculate the start and end dates for the current month
        $startOfMonth = $today->startOfMonth()->toDateString();
        $endOfMonth = $today->endOfMonth()->toDateString();

        // Retrieve orders for the current week
        $pesananMingguIni = Pesanan::whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->where('status_pemesanan', 'riwayat')
            ->get();

        // Retrieve orders for the current month
        $pesananBulanIni = Pesanan::whereBetween('created_at', [$startOfMonth, $endOfMonth])->where('status_pemesanan', 'riwayat')
            ->get();

        // Calculate total payments for today
        // $totalPembayaranHariIni = $this->calculateTotalPayments($pesananHariIni);

        // Calculate total payments for the current week
        $totalPembayaranMingguIni = $this->calculateTotalPayments($pesananMingguIni);

        // Calculate total payments for the current month
        $totalPembayaranBulanIni = $this->calculateTotalPayments($pesananBulanIni);

        $today2 = Carbon::today()->toDateString();
        $pesananHariIni = Pesanan::whereDate('created_at', $today2)->where('status_pemesanan', 'riwayat')
        ->get();

        // Calculate total payments for each day
        $totalPembayaranPerDay = [];
        foreach ($pesananHariIni as $item) {
            $totalHariIni = 0;
            foreach ($item->Detail as $detail) {
                $totalHariIni += (int) $detail->Cart->Foods->price * (int) $detail->Cart->quantity;
            }
            $totalPembayaranPerDay[$item->created_at->toDateString()][] = $totalHariIni;
        }

        return view('detail-keuangan', compact('totalPembayaranPerDay', 'totalPembayaranMingguIni', 'totalPembayaranBulanIni', 'today', 'pesananHariIni', 'pesananBulanIni'));
    }

    private function calculateTotalPayments($pesanan)
    {
        $totalPembayaran = 0; // Initialize total price counter
        foreach ($pesanan as $item) {
            foreach ($item->Detail as $detail) {
                // Calculate the total price for each order
                $totalPembayaran += (int) $detail->Cart->Foods->price * (int) $detail->Cart->quantity;
            }
        }
        return [$totalPembayaran]; // Return total price as an array
    }

    public function dproduct()
    {
        $product = Food::all();

        return view('detail-product', compact('product'));
    }

    public function pSekarang()
    {
        $pemesanan = Pesanan::with('Detail')
            ->whereIn('status_pemesanan', ['terima', 'selesai'])
            ->latest()
            ->get();


        return view('pesanan-sekarang', [
            'pemesanan' => $pemesanan
        ]);
    }

    public function pBatal()
    {
        // Retrieve all Pesanans with their related Carts and Foods
        $pemesanan = Pesanan::with('Detail')
            ->where('status_pemesanan', ['batal'])
            ->latest()
            ->get();


        return view('pesanan-batal', [
            'pemesanan' => $pemesanan
        ]);
    }
}
