<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class StockProduct extends Model
{
    protected $fillable = [
        'product_id',
        'warehouse_id',
        'stock',
    ];
}
