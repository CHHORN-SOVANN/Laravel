<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BorrowingModel;
use App\Models\BookModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
class ReturnBooksController extends Controller
{
    public function index(){
        $return = DB::table('tbl_borrow_records')
            ->join('tbl_books', 'tbl_borrow_records.book_id', '=', 'tbl_books.book_id')
            ->join('tbl_users', 'tbl_borrow_records.user_id', '=', 'tbl_users.user_id')
            ->join('tbl_authors', 'tbl_books.author_id', '=', 'tbl_authors.author_id')
            ->select(
                'tbl_users.user_id as UserID',
                'tbl_books.book_id as BookID',
                'tbl_borrow_records.borrowing_id as BorrowingID',
                'tbl_borrow_records.borrow_date as BorrowDate',
                'tbl_borrow_records.due_date as dueDate',
                'tbl_books.title as BookTitle',
                'tbl_authors.author_name as Author',
                'tbl_users.FullName as Borrower',
                'tbl_borrow_records.return_date as ReturnDate',
                'tbl_borrow_records.status as Status'
            )
            ->get();
            
        return response()->json([
            'success' => true,
            'data' => $return
        ], 200);
    }
    
    public function returnBook(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'return_date' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            $borrow = BorrowingModel::find($id);

            if (!$borrow) {
                return response()->json([
                    'success' => false,
                    'message' => 'Borrowing record not found'
                ], 404);
            }

            if ($borrow->status === 'Returned') {
                return response()->json([
                    'success' => false,
                    'message' => 'Book already returned'
                ], 400);
            }

            // ✅ Update borrowing record
            $borrow->update([
                'return_date' => $request->return_date ?? Carbon::now()->format('Y-m-d'),
                'status' => 'Returned'
            ]);

            // ✅ Update book stock
            $book = BookModel::find($borrow->book_id);
            if ($book) {
                $book->increment('available_quantity');
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Book returned successfully',
                'data' => $borrow
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error returning book',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}