<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Author extends Model
{
    use HasFactory;

    /**
     * Kolom yang bisa diisi (mass assignment).
     */
    protected $fillable = [
        'name',
        'email',
        'birthdate',
        'nationality',
        'website',
        'bio',
    ];

    /**
     * Relasi ke tabel books.
     * Satu Author bisa punya banyak Book.
     */
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }
}
