<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class SaleReturn extends Model
{
    protected $fillable = [
        'sale_id',
        'return_date',
        'total_amount',
        'reason',
    ];
}
