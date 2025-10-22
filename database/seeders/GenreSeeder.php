<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk tabel genres
     */
    public function run(): void
    {
        Genre::insert([
            [
                'name' => 'Fantasy',
            ],
            [
                'name' => 'Mystery',
            ],
            [
                'name' => 'Thriller',
            ],
            [
                'name' => 'Romance',
            ],
            [
                'name' => 'Science Fiction',
            ],
        ]);
    }
}
