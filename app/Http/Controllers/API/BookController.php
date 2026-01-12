<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BookModel;
use App\Models\FinesModel;
use ValueError;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\BorrowingModel;

class BookController extends Controller
{
   
    public function index()
    {
        $books = DB::table('tbl_books')
            ->join('tbl_authors', 'tbl_books.author_id', '=', 'tbl_authors.author_id')
            ->join('tbl_publishers', 'tbl_books.publisher_id', '=', 'tbl_publishers.publisher_id')
            ->join('tbl_categories', 'tbl_books.category_id', '=', 'tbl_categories.category_id')
            ->select(
                'tbl_books.book_id',
                'tbl_books.title',
                'tbl_books.isbn',
                'tbl_books.year_published',
                'tbl_books.stock_quantity',
                'tbl_books.available_quantity',
                'tbl_books.price',
                'tbl_books.description',
                'tbl_books.cover_image',
                'tbl_authors.author_name as author',
                'tbl_publishers.publisher_name as publisher',
                'tbl_categories.category_name as category',
                'tbl_categories.category_id as category_id'
            )
            ->get();
            if($books->isEmpty()){
                return response() -> json(['success' => false, 'message' => 'Book not found'], 404);
            }
            return response() -> json(['success' => true, 'message' => 'Book retrieved successfully', 'data' => $books], 200);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|min:3|max:255',
            'isbn' => 'required|digits:10',
            'year_published' => 'required|integer|min:1900|max:' . date('Y'),
            'author_id' => 'required|integer',
            'category_id' => 'required|integer',
            'publisher_id' => 'required|integer',
            'stock_quantity' => 'required|integer|min:0',
            'available_quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'cover_image' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $image_base64 = $request->cover_image;

        if (!preg_match('/^data:image\/(\w+);base64,/', $image_base64, $type)) {
            return response()->json(['success' => false, 'message' => 'Invalid image format'], 400);
        }

        $extension = strtolower($type[1]);
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            return response()->json(['success' => false, 'message' => 'Invalid image type'], 400);
        }

        $image_base64 = substr($image_base64, strpos($image_base64, ',') + 1);
        $imageData = base64_decode($image_base64);

        if ($imageData === false) {
            return response()->json(['success' => false, 'message' => 'Image decode failed'], 400);
        }

        $folder = 'Books/Covers';
        Storage::disk('public')->makeDirectory($folder);

        $filename = Str::random(20) . '.' . $extension;
        $filePath = $folder . '/' . $filename;
        Storage::disk('public')->put($filePath, $imageData);

        $book = BookModel::create([
            'title' => $request->title,
            'isbn' => $request->isbn,
            'year_published' => $request->year_published,
            'author_id' => $request->author_id,
            'category_id' => $request->category_id,
            'publisher_id' => $request->publisher_id,
            'stock_quantity' => $request->stock_quantity,
            'available_quantity' => $request->available_quantity,
            'price' => $request->price,
            'description' => $request->description,
            'cover_image' => $filePath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Book created successfully',
            'data' => $book
        ], 201);
    }
    public function getBookById($id)
    {
        $book = BookModel::with(['borrowings' => function ($query) {
            $query->latest('borrow_date')->limit(1);
        }])->find($id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found'
            ], 404);
        }

        $data = [
            'BookID' => $book->book_id,
            'Title' => $book->title,
            'BorrowStatus' => $book->borrowings->first()?->status ?? 'Available',
        ];

        return response()->json([
            'success' => true,
            'message' => 'Book retrieved successfully',
            'data' => $data
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $book = DB::table('tbl_books')
            ->join('tbl_authors', 'tbl_books.author_id', '=', 'tbl_authors.author_id')
            ->join('tbl_publishers', 'tbl_books.publisher_id', '=', 'tbl_publishers.publisher_id')
            ->join('tbl_categories', 'tbl_books.category_id', '=', 'tbl_categories.category_id')
            ->select(
                'tbl_books.book_id',
                'tbl_books.title',
                'tbl_books.isbn',
                'tbl_books.year_published',
                'tbl_books.stock_quantity',
                'tbl_books.available_quantity',
                'tbl_books.price',
                'tbl_books.description',
                'tbl_books.cover_image',
                'tbl_authors.author_name as author',
                'tbl_authors.author_id as author_id',
                'tbl_publishers.publisher_id as publisher_id',
                'tbl_categories.category_id as category_id',
                'tbl_publishers.publisher_name as publisher',
                'tbl_categories.category_name as category'
            )
            ->where('tbl_books.book_id', $id)
            ->first();

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Book retrieved successfully',
            'data' => $book
        ], 200);
    } 
        

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $books = BookModel::where('book_id', $id)->first();
        if(!$books){
            return response() -> json([
                'success' => false,
                'message' => 'Book not found'
            ], 404);
        }
        $request->validate([
            'title' => 'required|string|min:3|max:255',
            'isbn' => 'required|digits:10',
        ]);
        if($request->filled('cover_image')){
            $image_base64 = $request->cover_image;
            if (!preg_match('/^data:image\/(\w+);base64,/', $image_base64, $type)) {
                return response() -> json([
                    'success' => false,
                    'message' => 'Invalid image format'
                ], 400);
            }
            $extension = strtolower($type[1]);
            $image = substr($image_base64, strpos($image_base64, ',') + 1);
            $imageData = base64_decode($image);
            if($books->cover_image) {
                Storage::disk('public')->delete($books->cover_image);
            }
            $path = 'Books/Covers/' . Str::random(20) . '.' . $extension;
            Storage::disk('public') -> put($path, $imageData);
            $books->cover_image = $path;
        };
        $books->update([
            'title' => $request->title,
            'isbn' => $request->isbn,
            'year_published' => $request->year_published,
            'author_id' => $request->author_id,
            'category_id' => $request->category_id,
            'publisher_id' => $request->publisher_id,
            'stock_quantity' => $request->stock_quantity,
            'available_quantity' => $request->available_quantity,
            'price' => $request->price,
            'description' => $request->description,
            'cover_image' => $path,
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Book updated successfully',
            'data' => $books
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = BookModel::find($id);
        if (!$book) {
            return response() -> json([
                'success' => false,
                'message' => 'Book not found'
            ], 404);
        }
        if($book->cover_image){
            Storage::disk('public')->delete($book->cover_image);
        }
        $book->delete();
        return response() -> json([
            'success' => true,
            'message' => 'Book deleted successfully'
        ], 200);
    }
}
