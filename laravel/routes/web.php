<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;

// --- ROUTE OTENTIKASI (Login & Sign Up) ---

// Tampilan Form Sign Up
Route::get('/signup', [AuthController::class, 'showRegistrationForm'])->name('signUp'); 
// Proses Pendaftaran (Sign Up) - Menggunakan POST
Route::post('/signup', [AuthController::class, 'register']); 

// Tampilan Form Login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
// Proses Login - Menggunakan POST
Route::post('/login', [AuthController::class, 'login']);

// Proses Logout - Menggunakan POST dan harus sudah login (middleware 'auth')
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- ROUTE UTAMA DAN PUBLIK ---
Route::get('/', [ProductController::class, 'dashboard'])->name('home');
Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');

Route::get('/women', [ProductController::class, 'women'])->name('women');
Route::get('/men', [ProductController::class, 'men'])->name('men');
Route::get('/accessories', [ProductController::class, 'accessories'])->name('accessories');

Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// --- ROUTE TERPROTEKSI (Membutuhkan Login) ---
// Hanya bisa diakses jika user sudah login.
Route::middleware(['auth'])->group(function () {
    
    Route::get('/profile', function () {
        return view('profile'); 
    })->name('profile');

    // Wishlist
    Route::post('/wishlist/toggle/{id}', [ProductController::class, 'toggleWishlist'])->name('wishlist.toggle');
    Route::get('/wishlist', [ProductController::class, 'wishlist'])->name('wishlist');
    Route::post('/wishlist/remove/{id}', [ProductController::class, 'removeFromWishlist'])->name('wishlist.remove');

    // Cart
    Route::post('/cart/add/{id}', [ProductController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/remove/{id}', [ProductController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/cart', [ProductController::class, 'cart'])->name('cart');
    Route::post('/cart/update/{id}', [ProductController::class, 'updateCart'])->name('cart.update');


});
