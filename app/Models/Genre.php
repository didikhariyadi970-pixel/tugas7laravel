<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    use HasFactory;

    /**
     * Kolom yang bisa diisi (mass assignment)
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Relasi ke Book
     * Satu Genre bisa punya banyak Book
     */
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
