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
        Schema::create('mechanical_test_standards', function (Blueprint $table) {
            $table->id();
            $table->string('standard_tensile')->nullable();
            $table->string('standard_coatingweight')->nullable();
            $table->string('standard_puntir')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mechanical_test_standards');
    }
};
