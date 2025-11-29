<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
    use HasFactory;

    protected $table = 'shipping';
    protected $primaryKey = 'shippingID';
    public $timestamps = false;

    protected $fillable = [
        'orderID',
        'tracking_number',
        'carrier',
        'status',
        'estimated_delivery'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'orderID', 'orderID');
    }
}