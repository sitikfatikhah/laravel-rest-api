<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class PurchaseReturn extends Model
{
    protected $fillable = [
        'purchase_id',
        'supplier_id',
        'product_id',
        'product_unit',
        'quantity',
        'unit',
        'purchase_price',
        'return_date',
        'total_amount',
        'reason',
    ];
}
