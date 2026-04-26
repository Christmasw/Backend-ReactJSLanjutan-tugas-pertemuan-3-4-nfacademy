<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;

class GenreController extends Controller
{
    // ✅ SHOW
    public function show($id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'message' => 'Genre not found'
            ], 404);
        }

        return response()->json($genre);
    }

    // ✅ UPDATE
    public function update(Request $request, $id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'message' => 'Genre not found'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'required'
        ]);

        $genre->update($validated);

        return response()->json([
            'message' => 'Genre updated',
            'data' => $genre
        ]);
    }

    // ✅ DESTROY
    public function destroy($id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'message' => 'Genre not found'
            ], 404);
        }

        $genre->delete();

        return response()->json([
            'message' => 'Genre deleted'
        ]);
    }
}