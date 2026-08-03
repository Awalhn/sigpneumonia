<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Puskesmas;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Superadmin
        User::updateOrCreate(
            ['role' => 'superadmin'],
            [
                'name' => 'Super Administrator',
                'email' => 'superadmin@dinkesjember.go.id',
                'password' => Hash::make('password123'),
                'puskesmas_id' => null,
            ]
        );

        // 2. Akun Admin Dinkes
        User::firstOrCreate(
            ['email' => 'admin@dinkes.jember.go.id'],
            [
                'name' => 'Petugas Dinkes Jember',
                'password' => Hash::make('password123'),
                'role' => 'dinkes',
                'puskesmas_id' => null,
            ]
        );

        // 2. Akun Khusus untuk Seluruh (50) Puskesmas di Kabupaten Jember
        $puskesmasList = Puskesmas::all();

        foreach ($puskesmasList as $pkm) {
            $slug = Str::slug($pkm->nama_puskesmas);
            $email = "pkm.{$slug}@jember.go.id";
            $name = "Petugas Puskesmas " . $pkm->nama_puskesmas;

            User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('password123'),
                    'role' => 'puskesmas',
                    'puskesmas_id' => $pkm->id,
                ]
            );
        }
    }
}
