<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ListToBorrowingController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('tbl_books')
            ->join('tbl_authors', 'tbl_books.author_id', '=', 'tbl_authors.author_id')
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
                'tbl_categories.category_name as category_name'
            );

        if ($request->filled('category_name')) {
            $query->where('tbl_categories.category_name', $request->category_name);
        }

        if ($request->filled('title')) {
            $query->where('tbl_books.title', 'LIKE', '%' . $request->title . '%');
        }

        $query->where('tbl_books.available_quantity', '>', 0);

        $listBooks = $query->get();

        if ($listBooks->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Book retrieved successfully',
            'data' => $listBooks
        ], 200);
    }
}
