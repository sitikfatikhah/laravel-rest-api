<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\Product;
use App\Models\Api\Purchase;
use App\Models\Api\PurchaseReturn;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseReturnController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $purchase = PurchaseReturn::latest()->get();
        return response()->json([
            "message" => "list data",
            "data" => $purchase
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'purchase_id'     => 'required|exists:purchases,id',
            'supplier_id'     => 'required|exists:suppliers,id',
            'product_id'      => 'required|exists:products,id',
            // HAPUS product_unit dari validasi, karena diisi otomatis
            'return_date'     => 'required|date',
            'quantity'        => 'required|numeric|min:0',
            'purchase_price'  => 'required|numeric|min:0',
            'reason'          => 'nullable|string',
        ]);

        // Ambil unit dari tabel products
        $product = Product::findOrFail($validated['product_id']);
        $validated['product_unit'] = $product->unit;

        // Hitung total
        $validated['total_amount'] = $validated['quantity'] * $validated['purchase_price'];

        $save = PurchaseReturn::create($validated);

        return response()->json([
            "message" => "store data",
            "data" => $save
        ], 201);
    }



    /**
     * Display the specified resource.
     */
    public function show(PurchaseReturn $purchaseReturn)
    {
        return response()->json([
            "message" => "show data",
            "data"    => $purchaseReturn
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PurchaseReturn $purchaseReturn)
    {
        $validated = $request->validate([
            'purchase_id'     => 'nullable|exists:purchases,id',
            'supplier_id'     => 'nullable|exists:suppliers,id',
            'product_id'      => 'nullable|exists:products,id',
            'return_date'     => 'nullable|date',
            'quantity'        => 'nullable|numeric|min:0',
            'purchase_price'  => 'nullable|numeric|min:0',
            'reason'          => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {

            // Jika product_id berubah → ambil unit dari product baru
            if (!empty($validated['product_id'])) {
                $product = Product::findOrFail($validated['product_id']);
                $validated['product_unit'] = $product->unit;
            }

            // Tentukan nilai qty & price (ambil dari input atau data lama)
            $qty   = $validated['quantity'] ?? $purchaseReturn->quantity;
            $price = $validated['purchase_price'] ?? $purchaseReturn->purchase_price;

            // Hitung ulang total
            $validated['total_amount'] = $qty * $price;

            // Update data
            $purchaseReturn->update($validated);

            DB::commit();

            // Refresh model agar response menampilkan data terbaru
            $purchaseReturn->refresh();

            return response()->json([
                "message" => "Purchase Return updated",
                "data"    => $purchaseReturn
            ], 200);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                "message" => "Failed to update purchase return",
                "error"   => $e->getMessage()
            ], 500);
        }
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PurchaseReturn $purchaseReturn)
    {
        $purchaseReturn->delete();

        return response()->json([
            "message" => "hapus data"
        ], 200);
    }
}
