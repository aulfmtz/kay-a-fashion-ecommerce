<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\OrderController;



Route::get('/signup', [AuthController::class, 'showRegistrationForm'])->name('signUp'); 
Route::post('/signup', [AuthController::class, 'register']); 

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])
    ->middleware('guest')
    ->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->middleware('guest')
    ->name('password.email');
    
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])
    ->middleware('guest')
    ->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->middleware('guest')
    ->name('password.update');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


Route::get('/', [ProductController::class, 'dashboard'])->name('home');
Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');

Route::get('/women', [ProductController::class, 'women'])->name('women');
Route::get('/men', [ProductController::class, 'men'])->name('men');
Route::get('/accessories', [ProductController::class, 'accessories'])->name('accessories');

Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

Route::get('/search', [ProductController::class, 'search'])->name('search');

Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [OrderController::class, 'placeOrder'])->name('checkout.place');

// --- ROUTE TERPROTEKSI (Membutuhkan Login) ---
Route::middleware(['auth'])->group(function () {
    
    // Profile Management (Dikelola oleh AuthController, yang memanggil OrderController jika section=order)
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::delete('/profile/delete', [AuthController::class, 'deleteAccount'])->name('profile.delete');

    // Order Status Update (TAMBAHAN INI)
    Route::post('/order/{id}/status/update', [OrderController::class, 'updateOrderStatus'])->name('order.update.status');

    // Wishlist
    Route::post('/wishlist/toggle/{id}', [ProductController::class, 'toggleWishlist'])->name('wishlist.toggle');
    Route::get('/wishlist', [ProductController::class, 'wishlist'])->name('wishlist');
    Route::post('/wishlist/remove/{id}', [ProductController::class, 'removeFromWishlist'])->name('wishlist.remove');

    // Cart
    Route::post('/cart/add/{id}', [ProductController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/remove/{id}', [ProductController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/cart', [ProductController::class, 'cart'])->name('cart');
    Route::post('/cart/update/{id}', [ProductController::class, 'updateCart'])->name('cart.update');

    //Product Detail
    Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

    //Buy Now
    Route::post('/product/{id}/buy-now', [OrderController::class, 'buyNow'])
    ->name('product.buyNow');
});