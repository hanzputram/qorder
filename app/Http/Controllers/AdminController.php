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
        // Validate request
        $request->validate([
            'name' => 'required|string',
            'stock' => 'required|integer|min:1',
            'price' => 'required|numeric',
            'picture' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        // Find the product based on $foodId
        $food = Food::find($foodId);

        if (!$food) {
            return redirect()->route('add.stock')->with('error', 'Produk tidak ditemukan.');
        }

        // Update product attributes
        $food->name = $request->input('name');
        $food->deskripsi = $request->input('deskripsi');
        $food->stock = $request->input('stock');
        $food->price = $request->input('price');
        // dd($request->all());

        if ($request->hasFile('picture')) {
            $image = $request->file('picture');
            $photoname = date('YmdHis') . '.' . $image->extension();
            $filePath =  public_path('/storage/pictures/'); // Specify the absolute path
            $image->move($filePath, $photoname); // Move the file to the correct destination
            $food->picture = '/storage/pictures/' . $photoname; // Include the directory in the picture path
        }
        $food->save();



        // Redirect back with success message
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
        $pemesanan = Pesanan::with('Detail')
            ->whereIn('status_pemesanan', ['process', 'batal'])
            ->latest()
            ->get();

        $PesananTerimaCount = Pesanan::where('status_pemesanan', 'terima');

        return view('dashboard', [
            'pemesanan' => $pemesanan,
            'PesananTerimaCount' => $PesananTerimaCount
        ]);
    }

    public function laporan(Request $request)
    {
        $laporanQuery = Pesanan::with('Detail')->whereIn('status_pemesanan', ['riwayat', 'riwayat-batal']);

        // Filter by date
        if ($request->has('date')) {
            $laporanQuery->whereDate('created_at', $request->date);
        }


        $today = Carbon::today()->toDateString();
        $pesananHariIni = Pesanan::whereDate('created_at', $today)
            ->where('status_pemesanan', 'riwayat')
            ->get();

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

        $startOfWeek = $today->startOfWeek()->toDateString();
        $endOfWeek = $today->endOfWeek()->toDateString();

        $startOfMonth = $today->startOfMonth()->toDateString();
        $endOfMonth = $today->endOfMonth()->toDateString();

        $pesananMingguIni = Pesanan::whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->where('status_pemesanan', 'riwayat')
            ->get();

        $pesananBulanIni = Pesanan::whereBetween('created_at', [$startOfMonth, $endOfMonth])->where('status_pemesanan', 'riwayat')
            ->get();

        $totalPembayaranMingguIni = $this->calculateTotalPayments($pesananMingguIni);

        $totalPembayaranBulanIni = $this->calculateTotalPayments($pesananBulanIni);

        $today2 = Carbon::today()->toDateString();
        $pesananHariIni = Pesanan::whereDate('created_at', $today2)
            ->where('status_pemesanan', 'riwayat')
            ->get();

        $totalPembayaranPerDay = [];
        foreach ($pesananHariIni as $item) {
            $totalHariIni = 0;
            foreach ($item->Detail as $detail) {
                $totalHariIni += (int) $detail->Cart->Foods->price * (int) $detail->Cart->quantity;
            }
            $totalPembayaranPerDay[$item->created_at->toDateString()][] = $totalHariIni;
        }

        $pesananMingguIniBatal = Pesanan::whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->where('status_pemesanan', 'riwayat-batal')
            ->get();

        $pesananBulanIniBatal = Pesanan::whereBetween('created_at', [$startOfMonth, $endOfMonth])->where('status_pemesanan', 'riwayat-batal')
            ->get();

        $pesananHariIniBatal = Pesanan::whereDate('created_at', $today2)
            ->where('status_pemesanan', 'riwayat-batal')
            ->get();

        $totalPembayaranHariIniBatal = $this->calculateTotalPayments($pesananHariIniBatal);

        $totalPembayaranMingguIniBatal = $this->calculateTotalPayments($pesananMingguIniBatal);

        $totalPembayaranBulanIniBatal = $this->calculateTotalPayments($pesananBulanIniBatal);

        $totalPembayaranPerDayBatal = [];
        foreach ($pesananHariIniBatal as $item) {
            $totalHariIniBatal = 0;
            foreach ($item->Detail as $detail) {
                $totalHariIniBatal += (int) $detail->Cart->Foods->price * (int) $detail->Cart->quantity;
            }
            $totalPembayaranPerDayBatal[$item->created_at->toDateString()][] = $totalHariIniBatal;
        }

        return view('detail-keuangan', compact('totalPembayaranPerDay', 'totalPembayaranMingguIni', 'totalPembayaranBulanIni', 'today', 'pesananHariIni', 'pesananBulanIni', 'pesananMingguIniBatal', 'pesananBulanIniBatal', 'pesananHariIniBatal', 'totalPembayaranPerDayBatal', 'totalPembayaranHariIniBatal', 'totalPembayaranMingguIniBatal', 'totalPembayaranBulanIniBatal'));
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

        $PesananMasukCount = Pesanan::where('status_pemesanan', 'process');


        return view('pesanan-sekarang', [
            'PesananMasukCount' => $PesananMasukCount,
            'pemesanan' => $pemesanan
        ]);
    }

    public function pBatal()
    {
        $pemesanan = Pesanan::with('Detail')
            ->where('status_pemesanan', ['batal'])
            ->latest()
            ->get();


        return view('pesanan-batal', [
            'pemesanan' => $pemesanan
        ]);
    }
}
