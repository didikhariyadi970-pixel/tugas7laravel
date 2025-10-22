<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk tabel authors
     */
    public function run(): void
    {
        Author::insert([
            [
                'name'        => 'J.K. Rowling',
                'email'       => 'jkrowling@example.com',
                'birthdate'   => '1965-07-31',
                'nationality' => 'British',
                'website'     => 'https://www.jkrowling.com',
                'bio'         => 'Penulis seri Harry Potter.',
            ],
            [
                'name'        => 'George R.R. Martin',
                'email'       => 'grrm@example.com',
                'birthdate'   => '1948-09-20',
                'nationality' => 'American',
                'website'     => 'https://www.georgerrmartin.com',
                'bio'         => 'Penulis A Song of Ice and Fire (Game of Thrones).',
            ],
            [
                'name'        => 'J.R.R. Tolkien',
                'email'       => 'tolkien@example.com',
                'birthdate'   => '1892-01-03',
                'nationality' => 'British',
                'website'     => null,
                'bio'         => 'Penulis The Lord of the Rings dan The Hobbit.',
            ],
            [
                'name'        => 'Dan Brown',
                'email'       => 'danbrown@example.com',
                'birthdate'   => '1964-06-22',
                'nationality' => 'American',
                'website'     => 'https://danbrown.com',
                'bio'         => 'Penulis The Da Vinci Code.',
            ],
            [
                'name'        => 'Agatha Christie',
                'email'       => 'christie@example.com',
                'birthdate'   => '1890-09-15',
                'nationality' => 'British',
                'website'     => null,
                'bio'         => 'Ratu misteri dengan karya-karya detektif terkenal.',
            ],
        ]);
    }
}
