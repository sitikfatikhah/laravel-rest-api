<?php

namespace App\Models\Api;

use App\Models\Api\Expense;
use App\Models\Api\Purchase;
use App\Models\Api\Supplier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentJournal extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_number',
        'reference_number',
        'payee',
        'category',
        'description',
        'amount',
        'payment_date',
        'method',
    ];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'reference_number', 'purchase_number');
    }

    public function expense()
    {
        return $this->belongsTo(Expense::class, 'reference_number', 'expense_number');
    }
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'reference_number', 'Supplier_name');
    }
}
