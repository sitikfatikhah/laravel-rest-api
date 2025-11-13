<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'id',
        'category_id',
        'sku',
        'barcode',
        'name',
        'brand',
        'type',
        'specification',
        'min_stock',
        'buy_price',
        'sell_price',
        'unit',
        'is_active',
    ];
}
