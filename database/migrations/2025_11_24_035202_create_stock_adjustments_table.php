<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->string('adjustment_reff');

            $table->unsignedBigInteger('product_id');       // relasi ke products
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');

            $table->bigInteger('adjust_qty');               // perubahan stok (+/-)

            $table->text('note')->nullable();               // catatan pada store()
            $table->text('reason');             // catatan pada update()

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_adjustments');
    }
};
