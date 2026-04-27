<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();

        return response()->json([
            'status' => 'success',
            'data' => $authors
        ]);
    }
    public function show(Author $author)
    {
        return response()->json($author);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $author = Author::create($request->all());

        return response()->json($author, 201);
    }

    public function update(Request $request, $id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json(['message' => 'Author tidak ditemukan'], 404);
        }

        $author->update($request->all());

        return response()->json($author);
    }

    public function destroy($id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json(['message' => 'Author tidak ditemukan'], 404);
        }

        $author->delete();

        return response()->json(['message' => 'Author berhasil dihapus']);
    }
}