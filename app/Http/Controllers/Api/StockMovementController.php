<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\Product as ApiProduct;
use App\Models\Api\Purchase;
use App\Models\Api\StockAdjustment;
use App\Models\Api\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{
    /**
     * -------------------------
     * FIFO FUNCTION
     * -------------------------
     */
    public function calculateFIFO($product_id, $qty_out)
    {
        $remaining = $qty_out;
        $total_cost = 0;

        $batches = Purchase::where('product_id', $product_id)
            ->whereColumn('qty_remaining', '>', 0)
            ->orderBy('id', 'asc')
            ->get();

        foreach ($batches as $batch) {
            if ($remaining <= 0) break;

            $use = min($remaining, $batch->qty_remaining);

            $total_cost += $use * $batch->unit_buy_price;

            // kurangi stok batch
            $batch->qty_remaining -= $use;
            $batch->save();

            $remaining -= $use;
        }

        return $total_cost;
    }


    /**
     * -------------------------
     * LIST DATA
     * -------------------------
     */
    public function index()
    {
        $data = StockMovement::latest()->get();

        return response()->json([
            "message" => "list data",
            "data" => $data
        ], 200);
    }

    /**
     * -------------------------
     * STORE WITH FIFO
     * -------------------------
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'       => 'required|exists:products,id',
            'reference_number' => 'nullable|string|max:255',
            'purchase_number'  => 'nullable|string|max:255',
            'invoice_number'   => 'nullable|string|max:255',
            'reference_code'   => 'nullable|string|max:255',
            'qty_in'           => 'nullable|numeric|min:0',
            'qty_out'          => 'nullable|numeric|min:0',
        ]);

        return DB::transaction(function () use ($validated) {

            $product = ApiProduct::findOrFail($validated['product_id']);

            // Ambil reference
            $reference = $validated['reference_number']
                ?? $validated['invoice_number']
                ?? $validated['purchase_number']
                ?? $validated['reference_code']
                ?? $validated['reference_code']
                ?? $validated['adjustment_reff']
                ?? $validated['reference_code']
                ?? null;

            $qty_in  = $validated['qty_in']  ?? 0;
            $qty_out = $validated['qty_out'] ?? 0;

            // ============================
            // 1. HITUNG PURCHASE AMOUNT
            // ============================
            $unit_price = 0;
            $buy_amount = 0;

            if ($qty_in > 0) {

                // Jika qty_in > 0 maka purchase_number wajib
                if (empty($validated['purchase_number'])) {
                    throw ValidationException::withMessages([
                        'purchase_number' => 'purchase_number wajib diisi jika qty_in > 0'
                    ]);
                }
                if (empty($validated['adjustment_reff'])) {
                    throw ValidationException::withMessages([
                        'adjustment_reff' => 'adjustment_reff wajib diisi jika qty_in > 0'
                    ]);
                }

                // Ambil purchase
                $purchase = Purchase::where('product_id', $product->id)
                    ->where('purchase_number', $validated['purchase_number'])
                    ->first();

                $adjustment = StockAdjustment::where('id', $adjustment->id)
                    ->where('adjustment_reff', $validated['adjustment_reff'])
                    ->first();

                if (!$purchase) {
                    throw ValidationException::withMessages([
                        'purchase_number' => 'purchase_number tidak ditemukan di tabel purchases'
                    ]);
                }
                if (!$adjustment) {
                    throw StockAdjustment::withMessages([
                        'adjustment_reff' => 'adjustment_reff tidak ditemukan di tabel adjustment'
                    ]);
                }

                $unit_price = $purchase->unit_buy_price;

                if ($unit_price <= 0) {
                    throw ValidationException::withMessages([
                        'purchase_amount' => 'Harga beli/unit_buy_price tidak valid'
                    ]);
                }

                // Wajib menghasilkan amount
                $buy_amount = $qty_in * $unit_price;
            }

            // ===============================
            // 2. HITUNG SELL AMOUNT (FIFO)
            // ===============================
            $sell_amount = 0;

            if ($qty_out > 0) {
                $sell_amount = $this->calculateFIFO($product->id, $qty_out);

                if ($sell_amount <= 0) {
                    throw ValidationException::withMessages([
                        'sell_amount' => 'sell_amount tidak boleh 0 ketika qty_out > 0'
                    ]);
                }
            }
            //adjustment
            if (isset($validated['adjust_qty']) && $validated['adjust_qty'] != 0) {
                $adjust = $validated['adjust_qty'];
                if ($adjust > 0) {
                    $qty_in = $adjust;
                    $qty_out = 0;
                    $buy_amount = 0;
                    $sell_amount = 0;
                } else {
                    $qty_in = 0;
                    $qty_out = abs($adjust);

                    $sell_amount = $this->calculateFIFO($product->id, $qty_out);
                    if ($sell_amount <= 0) {
                        throw ValidationException::withMessages([
                            'adjust_qty' => 'FIFO gagal menghitung amount'
                        ]);
                    }
                }
                $buy_amount = 0;
            }

            // ====================================
            // 3. HITUNG BALANCE QTY & BALANCE AMT
            // ====================================
            $prev = StockMovement::where('product_id', $product->id)
                ->orderBy('id', 'desc')
                ->first();

            $prev_qty  = $prev->qty_balance ?? 0;
            $prev_amt  = $prev->balance_amount ?? 0;

            $new_qty_balance    = $prev_qty + $qty_in - $qty_out;
            $new_amount_balance = $prev_amt + $buy_amount - $sell_amount;

            // Boleh tambahkan validasi wajib balance:
            if ($new_qty_balance < 0) {
                throw ValidationException::withMessages([
                    'qty_out' => 'Stok tidak cukup untuk qty_out'
                ]);
            }

            // ====================================
            // 4. SIMPAN STOCK MOVEMENT
            // ====================================
            $movement = StockMovement::create([
                'product_id'       => $product->id,
                'reference_number' => $reference,

                'sku'             => $product->sku,
                'name'            => $product->name,
                'brand'           => $product->brand,
                'category_id'     => $product->category_id,
                'type'            => $product->type,
                'unit'            => $product->unit,
                'specification'   => $product->specification,

                'qty_in'          => $qty_in,
                'buy_amount'      => $buy_amount,

                'qty_out'         => $qty_out,
                'sell_amount'     => $sell_amount,

                'qty_balance'     => $new_qty_balance,
                'balance_amount'  => $new_amount_balance,
            ]);

            return response()->json([
                "message" => "stock movement stored (with validation rules)",
                "data"    => $movement
            ], 201);
        });
    }


    /**
     * SHOW DATA
     */
    public function show(StockMovement $stockMovement)
    {
        return response()->json([
            "message" => "show data",
            "data"    => $stockMovement
        ], 200);
    }

    /**
     * -------------------------
     * UPDATE (TANPA FIFO)
     * -------------------------
     * Catatan:
     * - FIFO TIDAK digunakan untuk update
     * - Karena update FIFO dapat merusak perhitungan batch sebelumnya.
     */
    public function update(Request $request, StockMovement $stockMovement)
    {
        $validated = $request->validate([
            'reference_number' => 'nullable|string|max:255',
            'qty_in'           => 'nullable|numeric|min:0',
            'buy_amount'       => 'nullable|numeric|min:0',
            'qty_out'          => 'nullable|numeric|min:0',
            'sell_amount'      => 'nullable|numeric|min:0',
        ]);

        // Update langsung tanpa FIFO
        $stockMovement->update($validated);

        return response()->json([
            "message" => "stock movement updated",
            "data"    => $stockMovement
        ], 200);
    }

    /**
     * DELETE
     */
    public function destroy(StockMovement $stockMovement)
    {
        $stockMovement->delete();

        return response()->json([
            "message" => "hapus data"
        ], 200);
    }
}
