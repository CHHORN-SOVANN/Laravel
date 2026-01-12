<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BorrowingModel;
use App\Models\UserModel;
use App\Models\BookModel;
use Illuminate\Support\Facades\DB;
class BorrowReportController extends Controller
{
    public function report(Request $request)
    {
        $from = $request->input('from'); // e.g., '2025-01-01'
        $to = $request->input('to');     // e.g., '2025-12-31'

        $query = DB::table('tbl_borrow_records')
            ->join('tbl_users', 'tbl_borrow_records.user_id', '=', 'tbl_users.user_id')
            ->join('tbl_books', 'tbl_borrow_records.book_id', '=', 'tbl_books.book_id')
            ->select(
                'borrow_date as BorrowDate',
                'due_date as DueDate',
                'return_date as ReturnDate',
                'tbl_users.FullName as Borrower',
                'tbl_users.email as Email',
                'tbl_users.phone_number as PhoneNumber',
                'tbl_users.role as Role',
                'tbl_books.title as BookTitle',
                'tbl_books.price as BookPrice',
                'tbl_books.year_published as YearPublished',
                'tbl_books.isbn as ISBN',
            );

        // Apply date range filter if both dates are provided
        if ($from && $to) {
            $query->whereBetween('borrow_date', [$from, $to]);
        }

        $report = $query->get();

        return response()->json([
            'success' => true,
            'data' => $report
        ]);
    }

}
