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
        Schema::table('mechanical_tests', function (Blueprint $table) {
            $table->dropColumn([
                'standard_tensile',
                'standard_coatingweight',
                'standard_puntir',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mechanical_tests', function (Blueprint $table) {
            $table->string('standard_tensile')->nullable()->after('hasil_tensile');
            $table->string('standard_coatingweight')->nullable()->after('hasil_coatingweight');
            $table->string('standard_puntir')->nullable()->after('hasil_puntir');
        });
    }
};
