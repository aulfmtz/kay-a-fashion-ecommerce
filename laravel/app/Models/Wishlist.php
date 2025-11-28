<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;

    protected $table = 'wishlist';
    protected $primaryKey = 'wishlistID';

    // Tambahkan baris ini untuk menonaktifkan timestamps
    public $timestamps = false; 

    // ... (property $fillable atau $guarded Anda)

    protected $fillable = [
        'userID',
        'productID',
        // Jika Anda memiliki 'wishlistID' sebagai primary key yang bukan auto-increment,
        // pastikan juga untuk mendefinisikannya, tapi ini tidak wajib jika default Laravel
        // sudah cocok dengan primary key Anda.
    ];
}