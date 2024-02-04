<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustPageController;
use App\Http\Controllers\MidrandsController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/cart', [CustPageController::class, 'getCartData']);
Route::post('/pesan', [CustPageController::class, 'postCartData']);

Route::post('/pesanan/set', [CustPageController::class, 'pesananSet']);
Route::post('/pay', [MidrandsController::class, 'pay']);
