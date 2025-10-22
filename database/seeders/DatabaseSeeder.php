<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Jalankan semua seeder aplikasi
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,   // 🔹 Seeder untuk tabel users (admin & customer default)
            AuthorSeeder::class, // Seeder untuk tabel authors
            GenreSeeder::class,  // Seeder untuk tabel genres
            BookSeeder::class,   // Seeder untuk tabel books
        ]);
    }
}
