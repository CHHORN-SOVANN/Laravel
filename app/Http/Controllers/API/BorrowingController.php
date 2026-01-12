<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\BorrowingModel;
use App\Models\BookModel;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
class BorrowingController extends Controller
{
    // Borrow books
    public function index() { 
        $borrowings = BorrowingModel::with('book', 'user')->get();
        return response()->json([ 
            'success' => true, 
            'data' => $borrowings ]); 
        }
    public function sendMessageToTelegram($chatid, $message)
    {
        $token = env('TELEGRAM_TOKEN');
        Http::withOptions(['verify' => false])->post("https://api.telegram.org/bot{$token}/sendMessage", [
            'chat_id' => $chatid,
            'text' => $message,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => true
            
        ]);
    }
    public function borrowBooks(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:tbl_users,user_id',
            'books' => 'required|array',
            'books.*.book_id' => 'required|integer|exists:tbl_books,book_id',
            'books.*.quantity' => 'required|integer|min:1',
            'books.*.borrowed_date' => 'required|date',
            'books.*.due_date' => 'required|date',
            'books.*.return_date' => 'nullable|date',
            'books.*.status' => 'required|string'
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user_id = $request->user_id;
        $books = $request->books;

        DB::beginTransaction();

        try {
            $borrowedBooks = [];

            foreach($books as $b) {
                $book = BookModel::find($b['book_id']);

                if($book->available_quantity < $b['quantity']){
                    return response()->json([
                        'success' => false,
                        'message' => "Not enough books available for {$book->title}"
                    ], 400);
                }

                $book->available_quantity -= $b['quantity'];
                $book->save();

                // Create borrowing record
                $borrow = BorrowingModel::create([
                    'user_id' => $user_id,
                    'book_id' => $book->book_id,
                    'borrow_date' => $b['borrowed_date'],
                    'due_date' => $b['due_date'],
                    'return_date' => $b['return_date'],
                    'status' => $b['status'],
                    'quantity' => $b['quantity']
                ]);

                $borrowedBooks[] = $borrow;
                $adminId = env('ADMINID');
                $user = User::find($user_id);
                if($adminId) {
                    $borrowedDate = Carbon::parse($b['borrowed_date'])->format('M d, Y');
                    $dueDate = Carbon::parse($b['due_date'])->format('M d, Y');
                    $daysUntilDue = (int) Carbon::now()->diffInDays(
                        Carbon::parse($b['due_date']),
                        false
                    );
                    
                    $message = "📚 <b>NEW BOOK BORROWING ALERT</b>\n";
                    $message .= "━━━━━━━━━━━━━━━━━━━━━━\n\n";
                    
                    $message .= "👤 <b>BORROWER INFO</b>\n";
                    $message .= "▫️ Name: {$user->FullName}\n";
                    $message .= "▫️ Email: {$user->email}\n\n";
                    
                    $message .= "📖 <b>BOOK DETAILS</b>\n";
                    $message .= "▫️ Title: {$book->title}\n";
                    $message .= "▫️ Quantity: {$b['quantity']}\n";
                    $message .= "▫️ Status: " . ucfirst($b['status']) . "\n\n";
                    
                    $message .= "📅 <b>DATES</b>\n";
                    $message .= "▫️ Borrowed: {$borrowedDate}\n";
                    $message .= "▫️ Due Date: {$dueDate}\n";
                    $message .= "▫️ Days Until Due: {$daysUntilDue} days\n\n";
                    
                    $message .= "📦 <b>STOCK INFO</b>\n";
                    $message .= "▫️ Remaining: {$book->available_quantity}";
                    
                    // Add low stock warning
                    if($book->available_quantity <= 2) {
                        $message .= "\n\n⚠️ <b>LOW STOCK ALERT!</b>";
                    }
                    
                    $message .= "\n\n━━━━━━━━━━━━━━━━━━━━━━";
                    $message .= "\n⚠️ Please ensure return by due date";

                    $this->sendMessageToTelegram($adminId, $message);
                }

                if(count($borrowedBooks) > 1 && $adminId) {
                    $summaryMessage = "📊 <b>BORROWING SUMMARY</b>\n";
                    $summaryMessage .= "━━━━━━━━━━━━━━━━━━━━━━\n\n";
                    
                    $summaryMessage .= "👤 <b>BORROWER INFO</b>\n";
                    $summaryMessage .= "▫️ Name: {$user->FullName}\n";
                    $summaryMessage .= "▫️ Email: {$user->email}\n\n";
                    
                    $summaryMessage .= "📖 <b>BOOKS BORROWED</b>\n";
                    $summaryMessage .= "▫️ Total Items: " . count($borrowedBooks) . "\n\n";
                    
                    foreach($borrowedBooks as $index => $borrow) {
                        $book = BookModel::find($borrow->book_id);
                        $summaryMessage .= "  " . ($index + 1) . ". {$book->title}\n";
                        $summaryMessage .= "     Qty: {$borrow->quantity}\n";
                    }
                    
                    $dueDate = Carbon::parse($borrowedBooks[0]->due_date)->format('M d, Y');
                    $summaryMessage .= "\n⏰ <b>DUE DATE</b>\n";
                    $summaryMessage .= "▫️ All due by: {$dueDate}\n\n";
                    
                    $summaryMessage .= "━━━━━━━━━━━━━━━━━━━━━━\n";
                    $summaryMessage .= "Thank you! 🙏";
                    
                    // FIX: Changed from $message to $summaryMessage
                    $this->sendMessageToTelegram($adminId, $summaryMessage);
                }
            }
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Books borrowed successfully',
                'data' => $borrowedBooks
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
