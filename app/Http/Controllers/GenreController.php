<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::all();

        return response()->json([
            'status' => 'success',
            'data' => $genres
        ]);
    }
    public function show(Genre $genre)
    {
        return response()->json($genre);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $genre = Genre::create($request->all());

        return response()->json($genre, 201);
    }

    public function update(Request $request, $id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json(['message' => 'Genre tidak ditemukan'], 404);
        }

        $genre->update($request->all());

        return response()->json($genre);
    }

    public function destroy($id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json(['message' => 'Genre tidak ditemukan'], 404);
        }

        $genre->delete();

        return response()->json(['message' => 'Genre berhasil dihapus']);
    }
}