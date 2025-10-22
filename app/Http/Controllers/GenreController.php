<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class GenreController extends Controller
{
    /**
     * 🔹 Ambil semua genre
     */
    public function index(): JsonResponse
    {
        $genres = Genre::orderBy('id', 'asc')->get();

        return response()->json([
            'status'  => true,
            'message' => 'List of Genres',
            'data'    => $genres,
        ], 200, [], JSON_PRETTY_PRINT);
    }

    /**
     * 🔹 Tambah genre baru
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $genre = Genre::create($data);

        return response()->json([
            'status'  => true,
            'message' => 'Genre created successfully',
            'data'    => $genre,
        ], 201, [], JSON_PRETTY_PRINT);
    }

    /**
     * 🔹 Ambil detail genre berdasarkan ID
     */
    public function show(int $id): JsonResponse
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'status'  => false,
                'message' => 'Genre not found',
            ], 404, [], JSON_PRETTY_PRINT);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Genre detail',
            'data'    => $genre,
        ], 200, [], JSON_PRETTY_PRINT);
    }

    /**
     * 🔹 Update genre berdasarkan ID
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'status'  => false,
                'message' => 'Genre not found',
            ], 404, [], JSON_PRETTY_PRINT);
        }

        $data = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $genre->update($data);

        return response()->json([
            'status'  => true,
            'message' => 'Genre updated successfully',
            'data'    => $genre,
        ], 200, [], JSON_PRETTY_PRINT);
    }

    /**
     * 🔹 Hapus genre berdasarkan ID
     */
    public function destroy(int $id): JsonResponse
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'status'  => false,
                'message' => 'Genre not found',
            ], 404, [], JSON_PRETTY_PRINT);
        }

        $genre->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Genre deleted successfully',
        ], 200, [], JSON_PRETTY_PRINT);
    }
}
