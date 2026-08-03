<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ubah enum role di tabel users untuk menyertakan 'superadmin'
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('superadmin', 'dinkes', 'puskesmas') NOT NULL DEFAULT 'puskesmas'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('dinkes', 'puskesmas') NOT NULL DEFAULT 'puskesmas'");
    }
};
