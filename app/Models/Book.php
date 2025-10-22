<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    /**
     * Kolom yang bisa diisi (mass assignment)
     */
    protected $fillable = [
        'title',
        'author_id',
        'publisher',
        'year',
        'pages',
        'isbn',
        'summary',
    ];

    /**
     * Relasi ke Author
     * Satu buku hanya dimiliki oleh satu Author
     */
    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}
