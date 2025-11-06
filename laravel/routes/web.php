<?php

use Illuminate\Support\Facades\Route;

// Halaman Utama: Menunjuk ke dashboard
Route::get('/', function () {
    return view('dashboard');
})->name('home'); 

// Route untuk Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard'); 

// Route untuk Login
Route::get('/login', function () {
    return view('login');
})->name('login');

// Route untuk Women
Route::get('/women', function () {
    return view('women');
})->name('women'); 

// Route untuk Accessories
Route::get('/accessories', function () {
    return view('accessories');
})->name('accessories'); 

// Route untuk Cart
Route::get('/cart', function () {
    return view('cart');
})->name('cart'); 

// Route untuk Men
Route::get('/men', function () {
    return view('men');
})->name('men');

// Route untuk Sign Up
Route::get('/signUp', function () {
    return view('signUp');
})->name('signUp'); 

// Route untuk Wishlist
Route::get('/wishlist', function () {
    return view('wishlist');
})->name('wishlist'); 