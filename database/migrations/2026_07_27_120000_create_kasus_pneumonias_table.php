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
        Schema::create('kasus_pneumonias', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun');
            $table->integer('bulan'); // 1 = Januari, ..., 12 = Desember
            $table->foreignId('puskesmas_id')->constrained('puskesmases')->onDelete('cascade');
            $table->integer('target_penemuan_kasus_pneumonia')->nullable();
            $table->integer('penemuan_laki')->nullable();
            $table->integer('penemuan_perempuan')->nullable();
            $table->integer('populasi_balita')->nullable();
            $table->integer('jumlah_kematian')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->timestamps();

            $table->unique(['tahun', 'bulan', 'puskesmas_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kasus_pneumonias');
    }
};
