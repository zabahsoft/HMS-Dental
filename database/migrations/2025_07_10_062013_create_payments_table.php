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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->float('amount');
            $table->date('date');
            $table->time('time');
            $table->text('description')->nullable();
            $table->enum('payment_type', ["cash","check","bank_transfer"]);
            $table->enum('payment_status', ["paid","unpaid","complete","pending"]);
            $table->enum('discount', ['20', '30', '40', '50', '80', '100']);
            $table->foreignId('document_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
