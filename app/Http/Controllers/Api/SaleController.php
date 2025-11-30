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
        return response()->json(["message" => "list data", "data"    => $data], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'    => 'nullable|exists:customers,id',
            'sale_date'      => 'required|date',
            'product_id'     => 'required|exists:products,id',
            'qty'            => 'required|integer|min:1',
            'discount_id'    => 'nullable|exists:discounts,id',
            'payment_status' => 'required|in:unpaid,partial,paid',
        ]);

        return DB::transaction(function () use ($validated) {

            // ====== 1. GENERATE INVOICE OTOMATIS (RESET PER TAHUN) ======

            $year = date('Y'); // ambil tahun sekarang

            // Ambil invoice terakhir di tahun yg sama
            $lastInvoice = Sale::whereYear('created_at', $year)
                ->orderBy('id', 'desc')
                ->first();

            if ($lastInvoice) {
                // Ambil 3 digit terakhir
                $lastNumber = intval(substr($lastInvoice->invoice_number, -3));
                $nextNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            } else {
                // Tahun baru → reset ke 001
                $nextNumber = '001';
            }

            $validated['invoice_number'] = "INV-" . $year . "-" . $nextNumber;

            // ============================================================

            // Ambil product
            $product = Product::findOrFail($validated['product_id']);

            // Hitung diskon
            $discountValue = 0;
            if (!empty($validated['discount_id'])) {
                $discountModel = Discount::findOrFail($validated['discount_id']);
                $discountValue = $discountModel->amount; // %
            }

            $validated['price'] = $product->sell_price;

            // Subtotal
            $subtotal = $validated['price'] * $validated['qty'];

            // Diskon nominal
            $discountNominal = ($subtotal * $discountValue) / 100;

            // Total
            $validated['total_amount'] = $subtotal - $discountNominal;

            // Simpan data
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
            'sale_date'      => 'required|date',
            'product_id'     => 'required|exists:products,id',
            'qty'            => 'required|integer|min:1',
            'discount_id'    => 'nullable|exists:discounts,id',
            'payment_status' => 'required|in:unpaid,partial,paid',
        ]);

        return DB::transaction(function () use ($validated, $sale) {

            // ===== Ambil Data Produk Baru jika product_id berubah =====
            $product = Product::findOrFail($validated['product_id']);
            $validated['price'] = $product->sell_price;

            // ===== Hitung Diskon (persentase) =====
            $discountPercent = 0;
            if (!empty($validated['discount_id'])) {
                $discountModel = Discount::findOrFail($validated['discount_id']);
                $discountPercent = $discountModel->amount; // %
            }

            $subtotal = $validated['price'] * $validated['qty'];
            $discountNominal = ($subtotal * $discountPercent) / 100;

            // Total akhir
            $validated['total_amount'] = $subtotal - $discountNominal;

            // ===== Jangan Update invoice Number =====
            unset($validated['invoice_number']);

            // ===== Update Data Sale =====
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
