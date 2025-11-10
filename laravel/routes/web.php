<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


Route::get('/', function () {
    return view('dashboard');
})->name('home');

Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');


Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/signUp', function () {
    return view('signUp');
})->name('signUp');


Route::get('/women', [ProductController::class, 'women'])->name('women');
Route::get('/men', [ProductController::class, 'men'])->name('men');
Route::get('/accessories', [ProductController::class, 'accessories'])->name('accessories');


Route::get('/cart', function () {
    return view('cart');
})->name('cart');

Route::get('/wishlist', function () {
    return view('wishlist');
})->name('wishlist');

Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
