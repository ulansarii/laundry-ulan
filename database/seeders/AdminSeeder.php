<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Jalankan database seeds untuk akun Admin.
     */
    public function run(): void
    {
        // Menggunakan firstOrCreate agar tidak error jika seeder dijalankan ulang
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'], // Kunci pengecekan unik
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'), // Ganti dengan password yang kuat
                'email_verified_at' => now(),
            ]
        );
    }
}
