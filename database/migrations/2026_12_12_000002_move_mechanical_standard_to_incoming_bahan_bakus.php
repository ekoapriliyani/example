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
        Schema::table('incoming_bahan_bakus', function (Blueprint $table) {
            $table->string('standard_tensile')->nullable()->after('jenis_kawat');
            $table->string('standard_coatingweight')->nullable()->after('standard_tensile');
            $table->string('standard_puntir')->nullable()->after('standard_coatingweight');
        });

        Schema::dropIfExists('mechanical_test_standards');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('mechanical_test_standards', function (Blueprint $table) {
            $table->id();
            $table->string('standard_tensile')->nullable();
            $table->string('standard_coatingweight')->nullable();
            $table->string('standard_puntir')->nullable();
            $table->timestamps();
        });

        Schema::table('incoming_bahan_bakus', function (Blueprint $table) {
            $table->dropColumn([
                'standard_tensile',
                'standard_coatingweight',
                'standard_puntir',
            ]);
        });
    }
};
