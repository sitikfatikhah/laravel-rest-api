<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\SaleReturn;
use App\Models\Api\Product;
use App\Models\Api\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleReturnController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = SaleReturn::latest()->get();
        return response()->json([
            "message" => "list data",
            "data"    => $data
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'    => 'nullable|exists:customers,id',
            'invoice_number' => 'required|string|max:255|unique:sale_returns,invoice_number',
            'invoice_date'   => 'nullable|date|unique:sale_returns,invoice_date',
            'product_id'     => 'required|exists:products,id',
            'qty'            => 'required|integer|min:1',
            'discount_id'    => 'nullable|exists:discounts,id',
            'payment_status' => 'required|in:unpaid,partial,paid',
        ]);

        return DB::transaction(function () use ($validated) {

            $product = Product::findOrFail($validated['product_id']);

            // default diskon 0%
            $discountPercent = 0;
            if (!empty($validated['discount_id'])) {
                $discountPercent = Discount::findOrFail($validated['discount_id'])->amount;
            }

            $validated['price'] = $product->sell_price;

            // Hitung subtotal & diskon
            $subtotal = $validated['price'] * $validated['qty'];
            $discountNominal = ($subtotal * $discountPercent) / 100;

            // Total final
            $validated['total_amount'] = $subtotal - $discountNominal;

            $save = SaleReturn::create($validated);

            return response()->json([
                "message" => "store data",
                "data"    => $save
            ], 201);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(SaleReturn $saleReturn)
    {
        return response()->json([
            "message" => "show data",
            "data"    => $saleReturn
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SaleReturn $saleReturn)
    {
        $validated = $request->validate([
            'customer_id'    => 'nullable|exists:customers,id',
            'invoice_number' => 'required|string|max:255|unique:sale_returns,invoice_number,' . $saleReturn->id,
            'sale_date'      => 'required|date|unique:,invoice_datsale_returnse',
            'product_id'     => 'required|exists:products,id',
            'qty'            => 'required|integer|min:1',
            'discount_id'    => 'nullable|exists:discounts,id',
            'payment_status' => 'required|in:unpaid,partial,paid',
        ]);

        return DB::transaction(function () use ($validated, $saleReturn) {

            $product = Product::findOrFail($validated['product_id']);

            $discountPercent = 0;
            if (!empty($validated['discount_id'])) {
                $discountPercent = Discount::findOrFail($validated['discount_id'])->amount;
            }

            $validated['price'] = $product->sell_price;

            $subtotal = $validated['price'] * $validated['qty'];
            $discountNominal = ($subtotal * $discountPercent) / 100;

            $validated['total_amount'] = $subtotal - $discountNominal;

            $saleReturn->update($validated);

            return response()->json([
                "message" => "update data",
                "data"    => $saleReturn
            ], 200);
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SaleReturn $saleReturn)
    {
        $saleReturn->delete();

        return response()->json([
            "message" => "hapus data"
        ], 200);
    }
}
