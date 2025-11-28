<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // 1. Definisikan Nama Tabel (Wajib: Karena menggunakan singular 'product')
    // Model secara default mencari 'products'.
    protected $table = 'product'; 
    
    // 2. Definisikan Primary Key (Wajib: Karena menggunakan 'productID' bukan 'id')
    protected $primaryKey = 'productID'; 
    
    // 3. Kolom yang boleh diisi melalui Mass Assignment
    // Sesuaikan kolom-kolom ini dengan kolom aktual di tabel 'product' Anda.
    protected $fillable = [
        'product_name',
        'description',
        'price',
        'image_url',
        'categoryID',
        'stock_quantity',
        'size',
        'color',
        'image_url',
        // Tambahkan semua kolom lain yang ingin Anda ubah/isi
    ];

    // 4. Definisikan Relasi ke Wishlist (Hubungan One-to-Many)
    // Satu produk bisa ada di banyak wishlist.
    public function wishlists()
    {
        // Hubungkan ke Model Wishlist, dengan foreign key 'product_id' 
        // yang mengacu pada primary key 'productID' di Model ini.
        return $this->hasMany(Wishlist::class, 'productID', 'productID');
    }

    // 5. Definisikan Relasi ke Cart (Hubungan One-to-Many)
    // Satu produk bisa ada di banyak keranjang (cart).
    public function carts()
    {
        // Hubungkan ke Model Cart
        return $this->hasMany(Cart::class, 'productID', 'productID');
    }
}