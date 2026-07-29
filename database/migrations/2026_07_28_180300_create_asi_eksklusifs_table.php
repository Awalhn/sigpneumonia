<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('asi_eksklusifs');

        Schema::create('asi_eksklusifs', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun');
            $table->foreignId('puskesmas_id')->constrained('puskesmases')->onDelete('cascade');
            $table->integer('jumlah_sasaran')->nullable();
            $table->integer('total_capaian')->nullable();
            $table->decimal('persentase_asi', 8, 2)->nullable();
            $table->boolean('is_verified')->default(false);
            $table->timestamps();

            $table->unique(['tahun', 'puskesmas_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asi_eksklusifs');
    }
};
