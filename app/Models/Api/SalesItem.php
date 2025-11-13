<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class SalesItem extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'qty',
        'price',
        'discount',
        'subtotal',
    ];
}
