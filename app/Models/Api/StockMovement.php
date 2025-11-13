<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'product_id',
        'type',
        'reference_type',
        'reference_id',
        'quantity',

    ];
}
