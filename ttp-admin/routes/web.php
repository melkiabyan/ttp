<?php

use App\Http\Controllers\AdminAccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WhatsappController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Products CRUD
    Route::get('/product', [ProductController::class, 'index'])->name('products.index');
    Route::post('/product', [ProductController::class, 'store'])->name('products.store');
    Route::put('/product/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/product/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Categories CRUD
    Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Discounts CRUD
    Route::get('/discounts', [DiscountController::class, 'index'])->name('discounts.index');
    Route::post('/discounts', [DiscountController::class, 'store'])->name('discounts.store');
    Route::put('/discounts/{discount}', [DiscountController::class, 'update'])->name('discounts.update');
    Route::delete('/discounts/{discount}', [DiscountController::class, 'destroy'])->name('discounts.destroy');

    // Orders & Shipments
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

    // Layanan, Service & Kontraktor
    Route::get('/layanans', [LayananController::class, 'index'])->name('layanans.index');
    Route::post('/layanans', [LayananController::class, 'storeLayanan'])->name('layanans.store');
    Route::delete('/layanans/{layanan}', [LayananController::class, 'destroyLayanan'])->name('layanans.destroy');
    Route::post('/services', [LayananController::class, 'storeService'])->name('services.store');
    Route::put('/services/{service}', [LayananController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{service}', [LayananController::class, 'destroyService'])->name('services.destroy');
    Route::post('/kontraktors', [LayananController::class, 'storeKontraktor'])->name('kontraktors.store');
    Route::put('/kontraktors/{kontraktor}', [LayananController::class, 'updateKontraktor'])->name('kontraktors.update');
    Route::delete('/kontraktors/{kontraktor}', [LayananController::class, 'destroyKontraktor'])->name('kontraktors.destroy');

    // Active Carts monitor
    Route::get('/carts', [LayananController::class, 'carts'])->name('carts.index');
    Route::delete('/carts/clear-all', [LayananController::class, 'clearAllCarts'])->name('carts.clear');
    Route::delete('/carts/{cart}', [LayananController::class, 'destroyCart'])->name('carts.destroy');

    // WhatsApp Contact Settings
    Route::get('/whatsapp', [WhatsappController::class, 'index'])->name('whatsapp.index');
    Route::post('/whatsapp', [WhatsappController::class, 'store'])->name('whatsapp.store');
    Route::put('/whatsapp/{whatsapp}', [WhatsappController::class, 'update'])->name('whatsapp.update');
    Route::put('/whatsapp/{whatsapp}/activate', [WhatsappController::class, 'activate'])->name('whatsapp.activate');
    Route::delete('/whatsapp/{whatsapp}', [WhatsappController::class, 'destroy'])->name('whatsapp.destroy');

    // Admin Account Management (Super Admin only)
    Route::middleware('superadmin')->group(function () {
        Route::get('/accounts', [AdminAccountController::class, 'index'])->name('accounts.index');
        Route::post('/accounts', [AdminAccountController::class, 'store'])->name('accounts.store');
        Route::put('/accounts/{account}', [AdminAccountController::class, 'update'])->name('accounts.update');
        Route::put('/accounts/{account}/toggle', [AdminAccountController::class, 'toggleStatus'])->name('accounts.toggle');
        Route::delete('/accounts/{account}', [AdminAccountController::class, 'destroy'])->name('accounts.destroy');
    });
});
