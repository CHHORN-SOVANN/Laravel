<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FinesModel;

class FinesController extends Controller
{
    public function index()
    {
        $fines = FinesModel::with('borrowing.user', 'borrowing.book')->get();

        return response()->json([
            'success' => true,
            'data' => $fines
        ], 200);
    }

    public function show($id)
    {
        $fine = FinesModel::with('borrowing.user', 'borrowing.book')->find($id);

        if (!$fine) {
            return response()->json([
                'success' => false,
                'message' => 'Fine not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Fine retrieved successfully',
            'data' => $fine
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'borrowing_id' => 'required|exists:tbl_borrow_records,borrowing_id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $exists = FinesModel::where('borrowing_id', $request->borrowing_id)->exists();
        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Fine already exists for this borrowing'
            ], 409);
        }

        $fine = FinesModel::create([
            'borrowing_id' => $request->borrowing_id,
            'amount' => $request->amount,
            'paid_status' => 'Unpaid'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Fine created successfully',
            'data' => $fine
        ], 201);
    }

    public function payFine($id)
    {
        $fine = FinesModel::find($id);

        if (!$fine) {
            return response()->json([
                'success' => false,
                'message' => 'Fine not found'
            ], 404);
        }

        if ($fine->paid_status === 'Paid') {
            return response()->json([
                'success' => false,
                'message' => 'Fine already paid'
            ], 400);
        }

        $fine->paid_status = 'Paid';
        $fine->save();

        return response()->json([
            'success' => true,
            'message' => 'Fine paid successfully'
        ], 200);
    }
}
