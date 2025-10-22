<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BookController extends Controller
{
    /**
     * 🔹 Ambil semua data buku
     */
    public function index(): JsonResponse
    {
        $books = Book::with('author')
            ->orderBy('id', 'asc')
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'List of Books',
            'data'    => $books,
        ], 200, [], JSON_PRETTY_PRINT);
    }

    /**
     * 🔹 Ambil detail buku berdasarkan ID
     */
    public function show(int $id): JsonResponse
    {
        $book = Book::with('author')->find($id);

        if (!$book) {
            return response()->json([
                'status'  => false,
                'message' => 'Book not found',
            ], 404, [], JSON_PRETTY_PRINT);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Book detail',
            'data'    => $book,
        ], 200, [], JSON_PRETTY_PRINT);
    }

    /**
     * 🔹 Tambah buku baru
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title'      => 'required|string|max:150',
            'author_id'  => 'required|exists:authors,id',
            'publisher'  => 'nullable|string|max:100',
            'year'       => 'nullable|integer|min:1500|max:' . date('Y'),
            'pages'      => 'nullable|integer|min:1',
            'isbn'       => 'nullable|string|max:20|unique:books,isbn',
            'summary'    => 'nullable|string',
        ]);

        $book = Book::create($data);

        return response()->json([
            'status'  => true,
            'message' => 'Book created successfully',
            'data'    => $book,
        ], 201, [], JSON_PRETTY_PRINT);
    }

    /**
     * 🔹 Update buku berdasarkan ID
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status'  => false,
                'message' => 'Book not found',
            ], 404, [], JSON_PRETTY_PRINT);
        }

        $data = $request->validate([
            'title'      => 'sometimes|required|string|max:150',
            'author_id'  => 'sometimes|required|exists:authors,id',
            'publisher'  => 'sometimes|nullable|string|max:100',
            'year'       => 'sometimes|nullable|integer|min:1500|max:' . date('Y'),
            'pages'      => 'sometimes|nullable|integer|min:1',
            'isbn'       => 'sometimes|nullable|string|max:20|unique:books,isbn,' . $book->id,
            'summary'    => 'sometimes|nullable|string',
        ]);

        $book->update($data);

        return response()->json([
            'status'  => true,
            'message' => 'Book updated successfully',
            'data'    => $book,
        ], 200, [], JSON_PRETTY_PRINT);
    }

    /**
     * 🔹 Hapus buku berdasarkan ID
     */
    public function destroy(int $id): JsonResponse
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status'  => false,
                'message' => 'Book not found',
            ], 404, [], JSON_PRETTY_PRINT);
        }

        $book->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Book deleted successfully',
        ], 200, [], JSON_PRETTY_PRINT);
    }
}
