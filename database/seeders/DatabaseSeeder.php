<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Pembeli;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'username' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        Pembeli::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@email.com',
            'password' => Hash::make('demo123'),
            'token' => 'ebook-budi-001',
            'expired_date' => now()->addDays(30),
        ]);

        Pembeli::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@email.com',
            'password' => Hash::make('demo123'),
            'token' => 'ebook-budi-002',
            'expired_date' => now()->addDays(60),
        ]);
    }
}