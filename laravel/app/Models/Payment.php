<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payment'; // Nama tabel di database
    protected $primaryKey = 'paymentID'; // Primary key custom
    public $timestamps = false; // Karena tabel ini tidak punya created_at/updated_at

    protected $fillable = [
        'orderID',
        'amount',
        'pay_date',
        'pay_method',
        'status'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'orderID', 'orderID');
    }
}