<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth    ()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('pembeli.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/products', ProductController::class);
    Route::get('/orders', [OrderController::class, 'index'])->name('orders');
    Route::post('/orders/{transaction}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
});

Route::middleware(['auth', 'pembeli'])->prefix('produk')->name('pembeli.')->group(function () {
    Route::get('/', [PembeliController::class, 'index'])->name('index');
    Route::get('/checkout', [TransaksiController::class, 'show'])->name('checkout'); 
    Route::post('/checkout', [TransaksiController::class, 'store'])->name('checkout.store');
    Route::get('/riwayat', fn() => 'Coming soon')->name('riwayat');
    Route::get('/profil', fn() => 'Coming soon')->name('profil');
  Route::get('/{product}', [PembeliController::class, 'show'])->name('products.show');
});
require __DIR__.'/auth.php';
