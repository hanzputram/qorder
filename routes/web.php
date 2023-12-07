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

Route::get('/qorder', [CustPageController::class, 'index'])->name('qorder');
Route::get('/cart', [CustPageController::class, 'cart'])->name('cart');
Route::post('/add-to-cart/{product}', [CustPageController::class, 'addToCart'])->name('cart.add'); 
Route::put('/cart/{foodId}', [CustPageController::class, 'qtyupdate'])->name('cart.update'); 
Route::delete('/cart/remove', [CustPageController::class, 'remove'])->name('cart.remove');


Route::get('/dashboard', function () {
return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/products/create', [FoodController::class, 'create'])->name('products.create');
    Route::post('/products/store', [FoodController::class, 'store'])->name('products.store');
    Route::get('/addstock', [AdminController::class, 'stock'])->name('add.stock');
    Route::post('/foods/{id}/addstock', [AdminController::class, 'addStock'])->name('update.stocks');
    Route::delete('/foods/{id}', [AdminController::class, 'destroy'])->name('foods.destroy');
    Route::get('/foods/search', [AdminController::class, 'search'])->name('foods.search');
});


Route::get('/foods', [FoodController::class, 'index']);

require __DIR__ . '/auth.php';
