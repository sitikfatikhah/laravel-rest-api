<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\Product;
use App\Models\Api\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $purchase = Purchase::latest()->get(); // urutkan dari terbaru
        return response()->json([
            "message" => "list data",
            "data" => $purchase
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id'        => 'required|exists:suppliers,id',
            'product_id'         => 'required|exists:products,id',
            'quantity'           => 'required|numeric|min:0',
            'purchase_price'     => 'required|numeric|min:0',
            'purchase_discount'  => 'nullable|numeric|min:0',
            'expired_date'       => 'nullable|date',
            'status'             => 'required|in:draft,completed,canceled',
        ]);

        DB::beginTransaction();

        try {
            // Ambil unit produk langsung dari DB
            $product = Product::find($validated['product_id']);

            if (!$product) {
                return response()->json([
                    "message" => "product not found"
                ], 404);
            }

            // Auto number PO-YYYY-00001
            $year = date('Y');

            $lastPo = \App\Models\Api\Purchase::whereYear('created_at', $year)
                ->orderBy('id', 'desc')
                ->value('purchase_number');

            if ($lastPo) {
                $lastNumber = (int) substr($lastPo, -5);
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }

            $newPoNumber = "PO-{$year}-" . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            $validated['purchase_number'] = $newPoNumber;

            // Tambahkan otomatis UNIT dari tabel products
            $validated['product_unit'] = $product->unit;

            // Hitung total amount
            $subtotal = $validated['quantity'] * $validated['purchase_price'];
            $discountInput = $validated['purchase_discount'] ?? 0;

            $discountValue = $discountInput <= 1
                ? $subtotal * $discountInput
                : $discountInput;

            $validated['total_amount'] = max($subtotal - $discountValue, 0);

            // Simpan data
            $save = Purchase::create($validated);

            DB::commit();

            return response()->json([
                "message" => "store data",
                "data" => $save
            ], 201);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                "message" => "Failed to store data",
                "error" => $e->getMessage()
            ], 500);
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(Purchase $purchase)
    {
        return response()->json([
            "message" => "show data",
            "data"    => $purchase
        ], 200);
    }


    public function update(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'supplier_id'     => 'nullable|exists:suppliers,id',
            'purchase_number' => 'required|string|max:255|unique:purchases,purchase_number,' . $purchase->id,
            'product_id'      => 'required|exists:products,id',
            'quantity'        => 'required|numeric|min:0',
            'purchase_price'  => 'required|numeric|min:0',
            'purchase_discount'  => 'nullable|numeric|min:0',
            'expired_date'       => 'nullable|date',
            'status'             => 'required|in:draft,completed,canceled',
        ]);

        DB::beginTransaction();

        try {

            $subtotal = $validated['quantity'] * $validated['purchase_price'];
            $discountInput = $validated['purchase_discount'] ?? 0;

            if ($discountInput <= 1) {
                $discountValue = $subtotal * $discountInput;
            } else {
                $discountValue = $discountInput;
            }

            $validated['total_amount'] = max($subtotal - $discountValue, 0);

            $purchase->update($validated);

            DB::commit();

            return response()->json([
                "message" => "Purchase updated",
                "data" => $purchase
            ], 200);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                "message" => "Failed to update purchase",
                "error" => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Purchase $purchase)
    {
        $purchase->delete();

        return response()->json([
            "message" => "hapus data"
        ], 200);
    }
}
