<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            // Relasi ke produk
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();

            // Reference transaction number (purchase, sale, adjustment)
            $table->string('reference_number')->nullable();

            // Data produk (snapshot saat transaksi)
            $table->string('sku')->nullable();
            $table->string('name')->nullable();
            $table->string('brand')->nullable();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('type')->nullable();
            $table->string('unit')->nullable();
            $table->text('specification')->nullable();

            // From purchase table (stok masuk)
            $table->decimal('qty_in', 15, 2)->default(0);
            $table->decimal('buy_amount', 20, 2)->default(0);

            // From sale table (stok keluar)
            $table->decimal('qty_out', 15, 2)->default(0);
            $table->decimal('sell_amount', 20, 2)->default(0);

            // Balance (stok dan nilai)
            $table->decimal('qty_balance', 15, 2)->default(0);
            $table->decimal('balance_amount', 20, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
