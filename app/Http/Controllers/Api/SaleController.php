<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\Discount;
use App\Models\Api\Product;
use App\Models\Api\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Sale::latest()->get();
        return response()->json(["message" => "list data","data"    => $data], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'    => 'nullable|exists:customers,id',
            'invoice_number' => 'required|string|max:255|unique:sales,invoice_number',
            'sale_date'      => 'required|date',
            'product_id'     => 'required|exists:products,id',
            'qty'            => 'required|integer|min:1',
            'discount_id'    => 'nullable|exists:discounts,id',
            'payment_status' => 'required|in:unpaid,partial,paid',
        ]);

        return DB::transaction(function () use ($validated) {

            $product = Product::findOrFail($validated['product_id']);

            $discountValue = 0;
            if (!empty($validated['discount_id'])) {
                $discountModel = Discount::findOrFail($validated['discount_id']);
                $discountValue = $discountModel->amount; // ini % (persen)
            }

            $validated['price'] = $product->sell_price;

            // Hitung subtotal
            $subtotal = $validated['price'] * $validated['qty'];

            // Jika diskon dalam bentuk %
            $discountNominal = ($subtotal * $discountValue) / 100;

            $validated['total_amount'] = $subtotal - $discountNominal;

            $save = Sale::create($validated);

            return response()->json([
                "message" => "store data",
                "data"    => $save
            ], 201);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        return response()->json([
            "message" => "show data",
            "data"    => $sale
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'customer_id'    => 'nullable|exists:customers,id',
            'invoice_number' => 'required|string|max:255|unique:sales,invoice_number,' . $sale->id,
            'sale_date'      => 'required|date',
            'product_id'     => 'required|exists:products,id',
            'qty'            => 'required|integer|min:1',
            'discount_id'    => 'nullable|exists:discounts,id',
            'payment_status' => 'required|in:unpaid,partial,paid',
        ]);

        return DB::transaction(function () use ($validated, $sale) {

            $product = Product::findOrFail($validated['product_id']);

            $discountValue = 0;
            if (!empty($validated['discount_id'])) {
                $discountModel = Discount::findOrFail($validated['discount_id']);
                $discountValue = $discountModel->amount;
            }

            $validated['price'] = $product->sell_price;
            $validated['total_amount'] = ($validated['price'] * $validated['qty']) - $discountValue;


            // FIXED: harus menggunakan $sale->update()
            $sale->update($validated);

            return response()->json([
                "message" => "update data",
                "data"    => $sale
            ], 200);
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        $sale->delete();

        return response()->json([
            "message" => "hapus data"
        ], 200);
    }
}
