<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'cart';

    // PILIH SALAH SATU
    // protected $primaryKey = 'cartID';
    protected $primaryKey = 'paymentID'; 

    public $timestamps = false; 

    protected $fillable = [
        'userID',
        'productID',
        'quantity',
    ];
}