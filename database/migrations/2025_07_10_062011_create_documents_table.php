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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->enum('status', ["in_progress","absent","ended"])->default('in_progress');
            $table->decimal('discount')->nullable();
            $table->text('description')->nullable();
            $table->text('stomatology_plan_a')->nullable();
            $table->text('stomatology_plan_b')->nullable();
            $table->text('stomatology_plan_c')->nullable();
            $table->text('stomatology_plan_d')->nullable();
            $table->foreignId('patient_id');
            $table->timestamp('ended_at')->nullable();
            
            $table->foreignId('user_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
