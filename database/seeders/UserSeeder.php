<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Pastikan kolom 'email' ada di migrasi tabel users Anda
        User::create([
            'username' => 'admin',
            'email'    => 'milda4922@gmail.com', // ISI DENGAN EMAIL ASLI ANDA
            'password' => Hash::make('admin123'),    // Rekomendasi: pakai Hash::make
        ]);
    }
}