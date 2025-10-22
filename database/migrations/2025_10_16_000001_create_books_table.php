<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');                         // Judul buku
            $table->foreignId('author_id')                   // Relasi ke tabel authors
                  ->constrained('authors')
                  ->cascadeOnDelete();                       // Hapus buku jika author dihapus
            $table->string('publisher')->nullable();         // Penerbit
            $table->year('year')->nullable();                // Tahun terbit
            $table->integer('pages')->nullable();            // Jumlah halaman
            $table->string('isbn')->unique()->nullable();    // ISBN (unik)
            $table->text('summary')->nullable();             // Ringkasan / sinopsis
            $table->timestamps();                            // created_at & updated_at
        });
    }

    public function down(): void {
        Schema::dropIfExists('books');
    }
};
