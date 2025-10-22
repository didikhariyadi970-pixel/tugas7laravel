<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk tabel users
     */
    public function run(): void
    {
        // 🔹 Admin default
        User::create([
            'name'     => 'Super Admin',
            'email'    => 'admin@example.com',
            'password' => Hash::make('admin123'), // password = admin123
            'role'     => 'admin',
        ]);

        // 🔹 Customer default
        User::create([
            'name'     => 'Customer User',
            'email'    => 'customer@example.com',
            'password' => Hash::make('password123'), // password = password123
            'role'     => 'customer',
        ]);
    }
}
