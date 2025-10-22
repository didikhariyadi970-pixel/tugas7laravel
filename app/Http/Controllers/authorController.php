<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;

class AuthorController extends Controller
{
    /**
     * ✅ Ambil semua data penulis
     */
    public function index(): JsonResponse
    {
        $authors = Author::with('books')
            ->orderBy('id', 'asc')
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'List of Authors',
            'data'    => $authors,
        ], 200, [], JSON_PRETTY_PRINT);
    }

    /**
     * ✅ Ambil detail penulis berdasarkan ID
     */
    public function show(int $id): JsonResponse
    {
        $author = Author::with('books')->find($id);

        if (!$author) {
            return response()->json([
                'status'  => false,
                'message' => 'Author not found',
            ], 404, [], JSON_PRETTY_PRINT);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Author detail',
            'data'    => $author,
        ], 200, [], JSON_PRETTY_PRINT);
    }

    /**
     * ✅ Tambah penulis baru
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'name'        => 'required|string|max:100',
                'email'       => 'required|email|unique:authors,email',
                'birthdate'   => 'nullable|date',
                'nationality' => 'nullable|string|max:50',
                'website'     => 'nullable|string|max:150',
                'bio'         => 'nullable|string',
            ]);

            $author = Author::create($data);

            return response()->json([
                'status'  => true,
                'message' => 'Author created successfully',
                'data'    => $author,
            ], 201, [], JSON_PRETTY_PRINT);

        } catch (QueryException $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Database error: ' . $e->getMessage(),
            ], 500, [], JSON_PRETTY_PRINT);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500, [], JSON_PRETTY_PRINT);
        }
    }

    /**
     * ✅ Update penulis berdasarkan ID
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                'status'  => false,
                'message' => 'Author not found',
            ], 404, [], JSON_PRETTY_PRINT);
        }

        try {
            $data = $request->validate([
                'name'        => 'sometimes|required|string|max:100',
                'email'       => 'sometimes|required|email|unique:authors,email,' . $id,
                'birthdate'   => 'sometimes|nullable|date',
                'nationality' => 'sometimes|nullable|string|max:50',
                'website'     => 'sometimes|nullable|string|max:150',
                'bio'         => 'sometimes|nullable|string',
            ]);

            $author->update($data);

            return response()->json([
                'status'  => true,
                'message' => 'Author updated successfully',
                'data'    => $author,
            ], 200, [], JSON_PRETTY_PRINT);

        } catch (QueryException $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Database error: ' . $e->getMessage(),
            ], 500, [], JSON_PRETTY_PRINT);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500, [], JSON_PRETTY_PRINT);
        }
    }

    /**
     * ✅ Hapus penulis berdasarkan ID
     */
    public function destroy(int $id): JsonResponse
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                'status'  => false,
                'message' => 'Author not found',
            ], 404, [], JSON_PRETTY_PRINT);
        }

        try {
            $author->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Author deleted successfully',
            ], 200, [], JSON_PRETTY_PRINT);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500, [], JSON_PRETTY_PRINT);
        }
    }
}
        