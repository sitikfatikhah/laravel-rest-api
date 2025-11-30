<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_journals', function (Blueprint $table) {
            $table->id();
            $table->string('payment_number')->unique();     // nomor transaksi pembayaran
            $table->string('reference_number')->nullable();  // referensi pembayaran
            $table->string('payee');            // penerima pembayaran
            $table->string('category')->default('purchase');                     // kategori pembayaran expense or purchase
            $table->text('description')->nullable();        // deskripsi
            $table->decimal('amount', 15, 2);               // jumlah pembayaran
            $table->date('payment_date');                   // tanggal pembayaran
            $table->string('method');                       // cash, transfer, qris, dll
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_journals');
    }
};
