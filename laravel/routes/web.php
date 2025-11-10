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

    // Route untuk Cart
    Route::get('/cart', function () {
        return view('cart');
    })->name('cart'); 

    // Route untuk Wishlist
    Route::get('/wishlist', function () {
        return view('wishlist');
    })->name('wishlist');
});
