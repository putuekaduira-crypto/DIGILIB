<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserMassalSeeder extends Seeder
{
    public function run()
    {
        $namaDepan = ['Budi', 'Siti', 'Agus', 'Dewi', 'Rudi', 'Rina', 'Andi', 'Maya', 'Joko', 'Lestari', 'Fajar', 'Indah', 'Hendra', 'Sari', 'Dian', 'Eko', 'Nia', 'Taufik', 'Ayu', 'Rizky'];
        $namaBelakang = ['Santoso', 'Pratama', 'Wijaya', 'Saputra', 'Hidayat', 'Nugroho', 'Sari', 'Putri', 'Kusuma', 'Wardana', 'Siregar', 'Simanjuntak', 'Harahap', 'Nasution', 'Lubis'];

        // 1. Buat 100 User Biasa
        for ($i = 1; $i <= 100; $i++) {
            $depan = $namaDepan[array_rand($namaDepan)];
            $belakang = $namaBelakang[array_rand($namaBelakang)];
            $nama = $depan . ' ' . $belakang . ' ' . $i;
            $email = strtolower($depan . $i . '@gmail.com');

            User::create([
                'name' => $nama,
                'email' => $email,
                'password' => Hash::make('password123'),
                'role' => 'user',
                'created_at' => now()->subDays(rand(1, 365)), // Tanggal acak biar natural
            ]);
        }

        // 2. Buat 10 Admin
        for ($i = 1; $i <= 10; $i++) {
            $depan = $namaDepan[array_rand($namaDepan)];
            $belakang = $namaBelakang[array_rand($namaBelakang)];
            $nama = $depan . ' ' . $belakang . ' Admin ' . $i;
            $email = strtolower($depan . 'admin' . $i . '@digilib.com');

            User::create([
                'name' => $nama,
                'email' => $email,
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'created_at' => now()->subDays(rand(1, 365)),
            ]);
        }

        $this->command->info('Mantap! 100 User dan 10 Admin berhasil ditambahkan.');
    }
}
