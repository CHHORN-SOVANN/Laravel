<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\BookModel;
use App\Models\BorrowingModel;
use App\Models\CategoryModel;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Dashboard retrieved successfully',
            'data' => [
                'users' => User::count(),
                'books' => BookModel::count(),
                'borrowings' => BorrowingModel::count(),
                'categories' => CategoryModel::count(),
            ]
        ], 200);
    }
    public function LastSixMonths()
    {
        $sixMonthsAgo = Carbon::now()->subMonths(6);

        $borrowings = DB::table('tbl_borrow_records')
            ->join('tbl_books', 'tbl_borrow_records.book_id', '=', 'tbl_books.book_id')
            ->join('tbl_users', 'tbl_borrow_records.user_id', '=', 'tbl_users.user_id')
            ->select(
                'tbl_borrow_records.borrowing_id as BorrowingID',
                'tbl_borrow_records.borrow_date as BorrowDate',
                'tbl_books.title as BookTitle',
                'tbl_users.FullName as BorrowerName',
                'tbl_users.email as Email',
                'tbl_users.phone_number as PhoneNumber'
            )
            ->where('tbl_borrow_records.borrow_date', '>=', $sixMonthsAgo)
            ->orderBy('tbl_borrow_records.borrow_date', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Borrow records from last 6 months',
            'data' => $borrowings
        ], 200);
    }

}
