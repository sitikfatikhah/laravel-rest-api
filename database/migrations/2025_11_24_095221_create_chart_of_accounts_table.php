<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('chart_of_accounts', function (Blueprint $table) {
            $table->id();

            // COA basic info
            $table->string('account')->unique();             // contoh: 1001, 5002, dst
            $table->string('name');                       // nama akun
            $table->enum('type', [
                'asset',
                'liability',
                'equity',
                'revenue',
                'expense'
            ]);

            // Struktur hirarki
            $table->unsignedBigInteger('parent_id')->nullable(); // parent COA
            $table->foreign('parent_id')->references('id')->on('chart_of_accounts')->nullOnDelete();

            // Deskripsi opsional
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chart_of_accounts');
    }
};
