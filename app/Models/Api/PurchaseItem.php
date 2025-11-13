<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    protected $fillable = [
        'purchase_id',
        'product_id',
        'qty',
        'price',
        'subtotal',
    ];
}
