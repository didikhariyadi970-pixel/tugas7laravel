<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message'   => 'Welcome to Bookstore API 🚀',
        'endpoints' => [
            'books'   => url('/api/books'),
            'authors' => url('/api/authors')
        ]
    ]);
});
