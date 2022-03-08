<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'variant_id', 'product_id', 'name', 'in_stock', 'price', 'ean'
    ];
}
