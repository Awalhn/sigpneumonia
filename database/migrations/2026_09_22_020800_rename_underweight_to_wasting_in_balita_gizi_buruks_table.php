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
        Schema::table('balita_gizi_buruks', function (Blueprint $table) {
            $table->renameColumn('total_underweight', 'total_wasting');
            $table->renameColumn('persentase_underweight', 'persentase_wasting');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('balita_gizi_buruks', function (Blueprint $table) {
            $table->renameColumn('total_wasting', 'total_underweight');
            $table->renameColumn('persentase_wasting', 'persentase_underweight');
        });
    }
};
