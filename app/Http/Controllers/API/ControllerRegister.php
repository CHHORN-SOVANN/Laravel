<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ControllerRegister extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'FullName' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:tbl_users,username',
            'email' => 'required|email|unique:tbl_users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $adminExists = User::whereRaw('LOWER(role) = ?', ['admin'])->exists();

        $role = $adminExists ? 'Student' : 'Admin';

        $user = User::create([
            'FullName' => $request->FullName,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role,
        ]);

        $token = $user->createToken('API Token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => $role === 'Admin'
                ? 'Admin created successfully'
                : 'User registered successfully',
            'user' => $user,
            'token' => $token
        ], 201);
    }
}
