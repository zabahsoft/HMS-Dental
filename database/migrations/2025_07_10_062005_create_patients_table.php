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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->integer('age')->nullable();
            $table->string('nid')->nullable();
            $table->string('father_name')->nullable();
            $table->enum('material_status', ["married","single","divorced","widowed"]);
            $table->string('husband_name')->nullable();
            $table->string('phone_number');
            $table->string('secondary_phone_number')->nullable();
            $table->string('address');
            $table->string('secondary_address')->nullable();
            $table->string('profile')->nullable();
            $table->string('voice')->nullable();
            $table->enum('sex', ["male","female"]);
            $table->string('interducer')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
