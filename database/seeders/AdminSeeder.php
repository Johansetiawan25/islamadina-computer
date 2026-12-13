<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@islamadina.com'],
            [
                'name' => 'Admin Islamadina Computer',
                'password' => Hash::make('AdminIsco2026!'),
                'role' => 'admin',
                'email_verified_at' => now(),
                'no_hp' => '081234567890',
                'alamat' => 'Toko Islamadina Computer',
            ]
        );
    }
}