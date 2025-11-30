<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\CashFlow;
use App\Models\Api\PaymentJournal;
use App\Models\Api\Purchase;
use App\Models\Api\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentJournalController extends Controller
{
    private function generatePaymentJournalNumber()
    {
        $prefix = 'PAY-' . now()->format('Ym') . '-'; // contoh: PAY-202511-

        // Ambil payment_number terakhir bulan ini dari tabel payment_journals
        $last = PaymentJournal::where('payment_number', 'like', $prefix . '%')
            ->latest('payment_number')
            ->first();

        $number = 1;

        if ($last) {
            $lastNumber = intval(substr($last->payment_number, -4)); // ambil 4 digit terakhir
            $number = $lastNumber + 1;
        }

        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT); // hasil: PAY-202511-0001
    }

    public function index()
    {
        return response()->json([
            "message" => "List Payment Journal",
            "data" => PaymentJournal::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        // Generate nomor otomatis
        $generatedNumber = $this->generatePaymentJournalNumber();
        $request->merge([
            'payment_number' => $generatedNumber,
            'description'    => $request->input('description', '-'), // default aman
        ]);

        // Validasi request
        $validated = $request->validate([
            'payment_number'   => 'required|string|max:255|unique:payment_journals,payment_number',
            'reference_number' => 'required|string|max:255',
            'payee'            => 'required|string|max:255',
            'category'         => 'required|string|max:255',
            'description'      => 'nullable|string',
            'amount'           => 'required|numeric|min:0',
            'payment_date'     => 'required|date',
            'method'           => 'required|string|max:255',
        ]);

        return DB::transaction(function () use ($validated) {

            $reference = $validated['reference_number'];
            $type = 'expense';

            // Cek apakah reference adalah nomor Purchase Order
            $purchase = Purchase::where('purchase_number', $reference)->first();
            if ($purchase) {
                $purchase->update(['status' => 'paid']);
                $validated['payee'] = $purchase->purchase_number;
            }

            // Jika bukan PO, cek apakah nama Supplier
            else {
                $supplier = Supplier::where('name', $reference)->first();
                if (!$supplier) {
                    return response()->json([
                        'message' => 'Supplier not found for reference: ' . $reference
                    ], 404);
                }
                $validated['payee'] = $supplier->name;
            }

            // Simpan ke PaymentJournal
            $paymentJournal = PaymentJournal::create([
                'payment_number'   => $validated['payment_number'],
                'reference_number' => $reference,
                'payee'            => $validated['payee'],
                'category'         => $validated['category'],
                'description'      => $validated['description'],
                'amount'           => $validated['amount'],
                'payment_date'     => $validated['payment_date'],
                'method'           => $validated['method'],
                'type'             => $type,
            ]);

            $cashflow = CashFlow::create([
                'cashflow_number'  => $validated['payment_number'],
                'cashflow_period'  => now()->format('Y-m-01'),
                'reference_number' => $reference,
                'description'      => $validated['description'] ?? '-',
                'amount'           => $validated['amount'],
                'type'             => $type,
            ]);


            return response()->json([
                'message' => 'Payment journal & cashflow created',
                'data' => [
                    'payment_journal' => $paymentJournal,
                    'cashflow'        => $cashflow,
                ]
            ], 201);
        });
    }


    public function show(PaymentJournal $paymentJournal)
    {
        return response()->json([
            "message" => "Payment Journal Detail",
            "data" => $paymentJournal
        ]);
    }

    public function update(Request $request, PaymentJournal $paymentJournal)
    {
        $validated = $request->validate([
            'payment_number'   => 'required|string|max:255|unique:payment_journals,payment_number,' . $paymentJournal->id,
            'reference_number' => 'required|string|max:255',
            'payee'            => 'required|string|max:255',
            'category'         => 'required|string|max:255',
            'description'      => 'nullable|string',
            'amount'           => 'required|numeric|min:0',
            'payment_date'     => 'required|date',
            'method'           => 'required|string|max:255',
        ]);

        $paymentJournal->update($validated);

        return response()->json([
            "message" => "Payment journal updated",
            "data" => $paymentJournal
        ]);
    }

    public function destroy(PaymentJournal $paymentJournal)
    {
        $paymentJournal->delete();

        return response()->json([
            "message" => "Payment journal deleted"
        ]);
    }
}
