<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel audit_logs (Audit Trail Sistem)
     */
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('nama_user');
            $table->string('role', 50)->index();
            $table->string('aksi', 50)->index();
            $table->string('modul', 100)->index();
            $table->text('deskripsi');
            $table->json('data_lama')->nullable();
            $table->json('data_baru')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi tabel audit_logs
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
