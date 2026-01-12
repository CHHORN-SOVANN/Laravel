<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BorrowingModel;

class BorrowedAndHistroyController extends Controller
{
    // Get current borrowings
    public function borrowed(Request $request)
    {
        $user = $request->user(); // uses sanctum guard automatically

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }

        // Use correct field for user id
        $userId = $user->user_id ?? $user->id;

        $borrowings = BorrowingModel::with('book')
            ->where('user_id', $userId)
            ->whereNull('return_date') // only borrowed, not returned
            ->get();

        if ($borrowings->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No borrowings found for this user'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Borrowings retrieved successfully',
            'data' => $borrowings
        ], 200);
    }

    // Get borrowing history (returned books)
    public function history(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }

        $userId = $user->user_id ?? $user->id;

        $history = BorrowingModel::with('book')
            ->where('user_id', $userId)
            ->whereNotNull('return_date') // only returned books
            ->orderBy('return_date', 'desc')
            ->get();

        if ($history->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No borrowing history found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Borrowing history retrieved successfully',
            'data' => $history
        ], 200);
    }
}
