<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashFlow extends Model
{
     use HasFactory;

    protected $fillable = [
        'cashflow_number',
        'cashflow_period',
        'type',
        'reference_number',
        'description',
        'amount',
    ];
}
