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
        Schema::create('pengaturan_deadlines', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun');
            $table->integer('bulan')->nullable(); // 1-12 untuk kasus bulanan, null untuk faktor risiko tahunan
            $table->string('tipe')->default('kasus'); // 'kasus', 'imunisasi', 'pcv', 'asi', 'gizi_buruk'
            $table->dateTime('tanggal_deadline');
            $table->boolean('is_unlocked')->default(false); // True jika Dinkes memberikan dispensasi buka kunci
            $table->timestamps();

            $table->unique(['tahun', 'bulan', 'tipe']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaturan_deadlines');
    }
};
