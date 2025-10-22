<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenreController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Semua endpoint API untuk Bookstore didefinisikan di sini.
| Semua route otomatis diprefix dengan "/api".
|--------------------------------------------------------------------------
*/

// ✅ Default Laravel (cek user login via Sanctum)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ✅ Welcome endpoint (cek API jalan)
Route::get('/', function () {
    return response()->json([
        'message'   => '📚 Welcome to Bookstore API 🚀',
        'endpoints' => [
            'books'    => url('/api/books'),
            'authors'  => url('/api/authors'),
            'genres'   => url('/api/genres'),
            'login'    => url('/api/login'),
            'register' => url('/api/register'),
            'me'       => url('/api/me'),
        ],
    ]);
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Login & Register)
|--------------------------------------------------------------------------
*/
Route::post('/register', function (Request $request) {
    $data = $request->validate([
        'name'     => 'required|string|max:100',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|string|min:6',
    ]);

    $user = User::create([
        'name'     => $data['name'],
        'email'    => $data['email'],
        'password' => Hash::make($data['password']),
        'role'     => 'customer', // default role
    ]);

    return response()->json([
        'status'  => true,
        'message' => 'User registered successfully',
        'data'    => $user
    ], 201);
});

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required'
    ]);

    if (!Auth::attempt($credentials)) {
        return response()->json([
            'status'  => false,
            'message' => 'Login failed, invalid credentials'
        ], 401);
    }

    $user = Auth::user();
    $token = $user->createToken('api_token')->plainTextToken;

    return response()->json([
        'status'  => true,
        'message' => 'Login successful',
        'token'   => $token,
        'role'    => $user->role
    ]);
});

// ✅ Endpoint untuk cek user yang login
Route::middleware('auth:sanctum')->get('/me', function (Request $request) {
    return response()->json([
        'status'  => true,
        'message' => 'User profile',
        'data'    => $request->user()
    ]);
});

/*
|--------------------------------------------------------------------------
| Routes untuk Customer (harus login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum'])->group(function () {
    // Authors
    Route::post('/authors', [AuthorController::class, 'store']);   // Create
    Route::put('/authors/{id}', [AuthorController::class, 'update']); // Update
    Route::get('/authors/{id}', [AuthorController::class, 'show']);   // Show

    // Books
    Route::post('/books', [BookController::class, 'store']);
    Route::put('/books/{id}', [BookController::class, 'update']);
    Route::get('/books/{id}', [BookController::class, 'show']);
});

/*
|--------------------------------------------------------------------------
| Routes untuk Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    // Authors
    Route::get('/authors', [AuthorController::class, 'index']); // Read All
    Route::delete('/authors/{id}', [AuthorController::class, 'destroy']); // Destroy

    // Genres
    Route::get('/genres', [GenreController::class, 'index']);
    Route::delete('/genres/{id}', [GenreController::class, 'destroy']);

    // Books
    Route::get('/books', [BookController::class, 'index']);
    Route::delete('/books/{id}', [BookController::class, 'destroy']);
});
