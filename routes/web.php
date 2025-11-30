<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('/auth/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/hasil_pembelian', function () {
    return view('hasil_pembelian');
})->middleware(['auth', 'verified'])->name('hasil_pembelian');

Route::get('/menu', function () {
    return view('menu.index');
})->middleware(['auth', 'verified'])->name('menu');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('menu', MenuController::class);
Route::post('/order/{id}', [MenuController::class, 'order'])->name('order');
Route::middleware(['auth'])->group(function () {
    Route::post('cart/{menuId}', [CartController::class, 'addToCart'])->name('cart.add'); // Menambahkan item ke keranjang
    Route::get('cart', [CartController::class, 'cart'])->name('menu.cart'); // Menampilkan keranjang
    Route::post('checkout', [CartController::class, 'processCheckout'])->name('checkout.process'); // Melakukan checkout
    Route::get('checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::get('/cart/remove/{id}', [CartController::class, 'removeItem'])->name('cart.remove');

});
require __DIR__.'/auth.php';
