<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\CustPageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/qorder/{id}', [CustPageController::class, 'index'])->name('qorder');
Route::get('/cart/{mejaId}', [CustPageController::class, 'cart'])->name('cart');
Route::post('/add-to-cart/{product}', [CustPageController::class, 'addToCart'])->name('cart.add'); 
Route::put('/cart/{foodId}/{mejaId}', [CustPageController::class, 'qtyupdate'])->name('cart.update'); 
Route::delete('/cart/remove', [CustPageController::class, 'remove'])->name('cart.remove');
Route::post('/checkout', [CustPageController::class, 'checkout'])->name('checkout');


Route::get('/dashboard', function () {
return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/products/create', [FoodController::class, 'create'])->name('products.create');
    Route::post('/products/store', [FoodController::class, 'store'])->name('products.store');
    Route::get('/mejaView', [FoodController::class, 'mejaView'])->name('meja.view');
    Route::post('/mejaCreate', [FoodController::class, 'meja'])->name('meja.create');
    Route::get('/addstock', [AdminController::class, 'stock'])->name('add.stock');
    Route::post('/foods/{id}/addstock', [AdminController::class, 'addStock'])->name('update.stocks');
    Route::delete('/foods/{id}', [AdminController::class, 'destroy'])->name('foods.destroy');
    Route::get('/foods/search', [AdminController::class, 'search'])->name('foods.search');
    Route::get('/admin/process-cash-payment', [AdminController::class, 'processCashPayment'])->name('admin.processCashPayment');
});


Route::get('/foods', [FoodController::class, 'index']);

require __DIR__ . '/auth.php';
