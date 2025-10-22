<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk tabel books
     */
    public function run(): void
    {
        Book::insert([
            [
                'title'     => 'Harry Potter and the Philosopher\'s Stone',
                'author_id' => 1,
                'publisher' => 'Bloomsbury',
                'year'      => 1997,
                'pages'     => 223,
                'isbn'      => '9780747532699',
                'summary'   => 'Kisah penyihir muda Harry Potter yang bersekolah di Hogwarts.',
            ],
            [
                'title'     => 'A Game of Thrones',
                'author_id' => 2,
                'publisher' => 'Bantam Spectra',
                'year'      => 1996,
                'pages'     => 694,
                'isbn'      => '9780553103540',
                'summary'   => 'Awal dari saga epik A Song of Ice and Fire.',
            ],
            [
                'title'     => 'The Fellowship of the Ring',
                'author_id' => 3,
                'publisher' => 'George Allen & Unwin',
                'year'      => 1954,
                'pages'     => 423,
                'isbn'      => '9780261103573',
                'summary'   => 'Petualangan Frodo Baggins untuk menghancurkan Cincin Sauron.',
            ],
            [
                'title'     => 'The Da Vinci Code',
                'author_id' => 4,
                'publisher' => 'Doubleday',
                'year'      => 2003,
                'pages'     => 689,
                'isbn'      => '9780385504201',
                'summary'   => 'Misteri konspirasi agama dan simbol tersembunyi di Eropa.',
            ],
            [
                'title'     => 'Murder on the Orient Express',
                'author_id' => 5,
                'publisher' => 'Collins Crime Club',
                'year'      => 1934,
                'pages'     => 256,
                'isbn'      => '9780007119318',
                'summary'   => 'Kasus detektif Hercule Poirot memecahkan misteri di kereta Orient Express.',
            ],
        ]);
    }
}
