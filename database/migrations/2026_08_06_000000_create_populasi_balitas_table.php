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
        Schema::dropIfExists('populasi_balitas');

        Schema::create('populasi_balitas', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun');
            $table->foreignId('puskesmas_id')->constrained('puskesmases')->onDelete('cascade');
            $table->integer('populasi_balita')->nullable();
            $table->timestamps();

            $table->unique(['tahun', 'puskesmas_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('populasi_balitas');
    }
};
