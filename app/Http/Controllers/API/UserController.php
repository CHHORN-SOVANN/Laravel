<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(User::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:tbl_users,username',
            'email' => 'required|email|unique:tbl_users,email',
            'password' => 'required|min:6',
        ]);
        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);
        return response()->json($user, 201);
    }
   public function unblocked($id)
{
    $user = User::find($id);

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not found',
        ], 404);
    }

    $user->status = 'Active';
    $user->save();

    return response()->json([
        'success' => true,
        'message' => 'User unblocked successfully',
    ], 200);
}

    public function blocked($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
            ], 404);
        }

        if ($user->status === 'blocked') {
            return response()->json([
                'success' => false,
                'message' => 'User is already blocked',
            ], 409);
        }

        $user->status = 'Blocked';
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'User blocked successfully',
        ], 200);
    }
    /**
     * Display the specified resource.
     */
    public function show(Request $request, ?string $idOrName = null)
    {
        // Normalize query param
        $status = strtolower($request->query('status')); // active | blocked | null

        $query = DB::table('tbl_users')
            ->select(
                'user_id',
                'FullName',
                'profile_picture',
                'status'
            );

        // Status filter (STRING-based)
        if ($status === 'active') {
            $query->where('status', 'Active');
        } elseif ($status === 'blocked') {
            $query->where('status', 'Blocked');
        }

        // Search by ID or FullName
        if (!empty($idOrName)) {
            $query->where(function ($q) use ($idOrName) {
                $q->where('user_id', $idOrName)
                ->orWhere('FullName', 'LIKE', '%' . $idOrName . '%');
            });
        }

        $users = $query->get();

        if ($users->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $users
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
