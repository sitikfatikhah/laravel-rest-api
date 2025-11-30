<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\Product;
use App\Models\Api\StockAdjustment;
use App\Models\Api\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockAdjustmentController extends Controller
{
    private function generateAdjustmetReff()
    {
        $prefix = 'ADJ-' . date('Y') . '-';
        $last = StockAdjustment::whereYear('created_at', date('Y'))->orderBy('id', 'desc')->first();
        if (!$last || !$last->adjustment_reff) {
            return $prefix . '00001';
        }
        $lastNumber = intval(substr($last->adjustment_reff, -5));
        $newNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
        return $prefix . $newNumber;
    }
    public function index()
    {
        $data = StockAdjustment::latest()->get();

        return response()->json([
            "message" => "list data",
            "data"    => $data
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'     => 'required|exists:products,id',
            'adjust_qty'     => 'required|numeric|not_in:0',
            'adjust_amount'  => 'nullable|numeric',
            'reason'         => 'required|string',
            'note'           => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {

            $product = \App\Models\Api\Product::findOrFail($validated['product_id']);

            $delta = $validated['adjust_qty'];
            $newStock = $product->stock + $delta;

            $product->update([
                'stock' => $newStock,
            ]);

            $refCode = $this->generateAdjustmetReff();

            $adj = \App\Models\Api\StockAdjustment::create([
                'product_id'      => $product->id,
                'adjust_qty'      => $delta,
                'adjust_amount'   => $validated['adjust_amount'] ?? 0,
                'balance'         => $newStock,
                'note'            => $validated['note'] ?? null,
                'reason'          => $validated['reason'],
                'adjustment_reff' => $refCode,
            ]);

            return response()->json([
                "message" => "Stock adjustment created",
                "data"    => $adj
            ], 201);
        });
    }



    public function show(StockAdjustment $stockAdjustment)
    {
        return response()->json([
            "message" => "show data",
            "data"    => $stockAdjustment
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'product_id'     => 'required|exists:products,id',
            'adjust_qty'     => 'required|numeric|not_in:0',
            'adjust_amount'  => 'nullable|numeric',
            'reason'         => 'required|string',
            'note'           => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated, $id) {

            $adjustment = StockAdjustment::findOrFail($id);
            $product    = Product::findOrFail($validated['product_id']);

            // --- 1. Hitung perubahan stok (revisi) ---
            $oldQty = $adjustment->adjust_qty;      // qty adjustment lama
            $newQty = $validated['adjust_qty'];     // qty adjustment baru

            // Selisih (delta revisi)
            // contoh: lama -5 → baru -2 => selisih +3
            $revisionDelta = $newQty - $oldQty;

            // --- 2. Hitung stok baru berdasarkan selisih ---
            $newStock = $product->stock + $revisionDelta;

            // --- 3. Update stok produk ---
            $product->update([
                'stock' => $newStock,
            ]);

            // --- 4. Update data adjustment ---
            $adjustment->update([
                'product_id'     => $product->id,
                'adjust_qty'     => $newQty,
                'adjust_amount'  => $validated['adjust_amount'] ?? 0,
                'balance'        => $newStock,
                'reason'         => $validated['reason'],
                'note'           => $validated['note'] ?? null,

                // reference_code tidak diubah
            ]);

            return back()->with('success', 'Stok berhasil diperbarui');
        });
    }




    public function destroy(StockAdjustment $stockAdjustment)
    {
        $stockAdjustment->delete();

        return response()->json([
            "message" => "hapus data"
        ], 200);
    }
}
