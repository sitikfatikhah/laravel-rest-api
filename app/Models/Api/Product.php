<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'id',
        'sku',
        'barcode',
        'name',
        'brand',
        'category_id', //electic parts, engine parts, cth
        'type', // turunan dari categori
        'specification',
        'min_stock',
        'buy_price',
        'sell_price',
        'unit',
        'is_active',
    ];
}
