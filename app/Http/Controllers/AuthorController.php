<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    // ✅ SHOW
    public function show($id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                'message' => 'Author not found'
            ], 404);
        }

        return response()->json($author);
    }

    // ✅ UPDATE
    public function update(Request $request, $id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                'message' => 'Author not found'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'required',
            'photo' => 'nullable',
            'bio' => 'nullable'
        ]);

        $author->update($validated);

        return response()->json([
            'message' => 'Author updated',
            'data' => $author
        ]);
    }

    // ✅ DESTROY
    public function destroy($id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                'message' => 'Author not found'
            ], 404);
        }

        $author->delete();

        return response()->json([
            'message' => 'Author deleted'
        ]);
    }
}