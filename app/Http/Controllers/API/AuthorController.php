<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AuthorModel;
class AuthorController extends Controller
{
    public function index(){
        $authors = AuthorModel::all();
        if($authors->isEmpty()){
            return response() -> json(['success' => false, 'message' => 'Author not found'], 404);
        }
        return response() -> json(['success' => true, 'message' => 'Author retrieved successfully', 'data' => $authors], 200);
    }
    public function store(Request $request){
        $request->validate([
            'author_name' => 'required|string|min:3|max:255',
        ]);
        $author = AuthorModel::create([
            'author_name' => $request->author_name
        ]);
        return response()->json(['success' => true, 'message' => 'Author created successfully', 'data' => $author], 201);
    }
    public function show($author_id)
    {
        $author = AuthorModel::find($author_id);

        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Author not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Author retrieved successfully',
            'data' => $author
        ], 200);
    }

    public function update(Request $request, string $author_id)
    {
        $author = AuthorModel::find($author_id);

        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Author not found'
            ], 404);
        }

        $author->update([
            'author_name' => $request->author_name
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Author updated successfully',
            'data' => $author
        ], 200);
    }
    public function destroy(string $author_id)
    {
        $author = AuthorModel::find($author_id);

        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Author not found'
            ], 404);
        }

        $author->delete();

        return response()->json([
            'success' => true,
            'message' => 'Author deleted successfully'
        ], 200);
    }

}
