<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerAssetsController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CustomerAssetsController::class, 'index'])->name('home');
Route::get('/home', [CustomerAssetsController::class, 'index'])->name('customer.home');

Route::view('/about', 'customer.frontend.about')->name('about');
Route::view('/contact', 'customer.frontend.contact')->name('contact');
Route::view('/terms', 'customer.frontend.terms')->name('terms');
Route::view('/syarat-ketentuan', 'customer.frontend.terms');

///////// start Layanan /////////
Route::prefix('layanan')->name('layanan.')->group(function () {
    Route::get('/rental', [LayananController::class, 'rental'])->name('rental');
    Route::get('/perbaikan', [LayananController::class, 'perbaikan'])->name('perbaikan');
    Route::get('/kontraktor', [LayananController::class, 'kontraktor'])->name('kontraktor');
    Route::get('/transportasi', [LayananController::class, 'transportasi'])->name('transportasi');
});
///////// end Layanan /////////

///////// start product /////////
Route::resource('product', ProductController::class)->only(['index', 'show']);
Route::get('/product-detail/{id}', [ProductController::class, 'show'])->name('product.show');
///////// end product /////////

///////// start Cart /////////
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/view', [CartController::class, 'view'])->name('cart.view');
Route::post('/cart/{id}/update', [CartController::class, 'updateQuantity'])->name('cart.update');
Route::delete('/cart/item/{id}', [CartController::class, 'destroy'])->name('cart.item.destroy');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
///////// end Cart /////////

///////// start Order /////////
Route::post('/place-order', [OrderController::class, 'store'])->name('order.store');
///////// end Order /////////

Route::get('/checkout', [CartController::class, 'index'])->name('checkout');
