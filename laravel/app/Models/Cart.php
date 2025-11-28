<?php

// app/Models/Cart.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'cart';
    protected $primaryKey = 'cartID';

    // Tambahkan baris ini untuk menonaktifkan timestamps
    public $timestamps = false; 

    // ... (property $fillable atau $guarded Anda)

    protected $fillable = [
        'userID',
        'productID',
        'quantity', // (atau nama kolom kuantitas Anda)
    ];
}