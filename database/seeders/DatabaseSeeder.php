<?php

namespace Database\Seeders;

// Baris ini wajib ada agar file mengenali Model User dan fungsi Hash
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabasSeSeeder extends Seeder
{
    /**
     * Jalankan database seeds.
     */
    public function run(): void
    {
        // 1. Membuat akun Admin (Sesuai Poin 2 Soal)
        User::create([
            'name' => 'Admin JobFinder',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Membuat akun Pelamar (Sesuai Poin 2 Soal)
        User::create([
            'name' => 'Pelamar JobFinder',
            'email' => 'pelamar@example.com',
            'password' => Hash::make('password'),
            'role' => 'pelamar',
        ]);
    }
}