<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class SaleGuarante extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'guarantee_type',
        'description',
        'start_date',
        'end_date',
        'active',
    ];
}
