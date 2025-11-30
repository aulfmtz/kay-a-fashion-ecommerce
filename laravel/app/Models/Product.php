<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'product';

    protected $primaryKey = 'productID';

    public $timestamps = false;

    protected $fillable = [
        'product_name',
        'description',
        'price',
        'image_url',
        'categoryID',
        'stock_quantity',
        'size',
        'color',
        'subCategoryID',
    ];

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class, 'productID', 'productID');
    }

    public function carts()
    {
        return $this->hasMany(Cart::class, 'productID', 'productID');
    }
}
