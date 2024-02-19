<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\CustPageController;
use App\Http\Controllers\QRCodeController;
use App\Http\Controllers\QRController;
use Illuminate\Routing\RouteRegistrar;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|\q
*/

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware('guest')->group(
    function () {
        Route::get('/qorder/{id}', [CustPageController::class, 'index'])->name('qorder');
        Route::get('/detail/qorder/{mejaId}/{foodId}', [CustPageController::class, 'detail'])->name('qorders');
        Route::get('/cart/{meja_id}', [CustPageController::class, 'cart'])->name('cart');
        Route::post('/add-to-cart/{product}', [CustPageController::class, 'addToCart'])->name('cart.add');
        Route::put('/cart/{cart_id}', [CustPageController::class, 'qtyupdate'])->name('cart.update');
        Route::delete('/cart/remove/{cart_id}', [CustPageController::class, 'remove'])->name('cart.remove');
        Route::post('/checkout', [CustPageController::class, 'checkout'])->name('checkout');
        Route::delete('/batal', [CustPageController::class, 'cBatal'])->name('batals');
    }
);


Route::get('/dashboard', [AdminController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/pesanan/{id}/set', [PesananController::class, 'setStatus'])->middleware(['auth'])->name('set.pesanan');
Route::get('/pesanan/{id}/terima', [PesananController::class, 'setTerima'])->middleware(['auth'])->name('set.terima');
Route::get('/pesanan/{id}/batal', [PesananController::class, 'setBatal'])->name('set.batal');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/create-qrcode', [QRCodeController::class, 'showForm'])->name('qrview');
    Route::post('/generate-qrcode', [QRCodeController::class, 'generateQRCode'])->name('generate-qrcode');
    Route::get('/products/create', [FoodController::class, 'create'])->name('products.create');
    Route::post('/products/store', [FoodController::class, 'store'])->name('products.store');
    Route::get('/addstock', [AdminController::class, 'stock'])->name('add.stock');
    Route::post('/foods/{id}/addstock', [AdminController::class, 'addStock'])->name('update.stocks');
    Route::delete('/foods/{id}', [AdminController::class, 'destroy'])->name('foods.destroy');
    Route::get('/detail-order', [AdminController::class, 'detailOrder'])->name('detail.order');
    Route::get('/detail-meja', [AdminController::class, 'detailMeja'])->name('detail.meja');
    Route::get('/detail-uang', [AdminController::class, 'detailUang'])->name('detail.uang');
    Route::get('/detail-product', [AdminController::class, 'dproduct'])->name('detail.product');
    Route::get('/pesanan-sekarang', [AdminController::class, 'pSekarang'])->name('pnow');
    Route::get('/pesanan-batal', [AdminController::class, 'pBatal'])->name('p.batal');
    Route::get('/mejaView', [FoodController::class, 'mejaView'])->name('meja.view');
    Route::post('/mejaCreate', [FoodController::class, 'meja'])->name('meja.create');
    Route::get('/admin/process-cash-payment', [AdminController::class, 'procwessCashPayment'])->name('admin.processCashPayment');
    Route::get('/LaporanView', [AdminController::class, 'laporan'])->name('laporan');
});


Route::get('/foods', [FoodController::class, 'index']);

require __DIR__ . '/auth.php';
