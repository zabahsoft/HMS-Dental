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
        Schema::create('drug_stock_transactions', function (Blueprint $table) {
            $table->id();
            $table->integer('quantity');
            $table->enum('type', ["in","out"]);
            $table->text('description')->nullable();
            $table->foreignId('drug_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drug_stock_transactions');
    }
};
