<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ControllerLogin extends Controller
{
    public function login(Request $request){
        $validator = Validator::make($request->all(),[
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response() -> json ([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)){
            return response() -> json ([
                'success' => false,
                'message' => 'Invalid email or password'
            ], 401);        
        }else{
            $token = $user->createToken('auth_token')->plainTextToken;
            if (Str::lower($user->status) === 'blocked') {
                return response()->json([
                    'success' => false,
                    'message' => 'User is blocked'
                ], 403);
            }
            return response() -> json ([
                'success' => true,
                'message' => 'User logged in successfully',
                'access_token' => $token,
                'user' => [
                    'id' => $user->user_id,
                    'FullName' => $user->FullName,
                    'username' => $user->username,
                    'email' => $user->email,
                    'role' => $user->role,
                    'profile_picture' => $user->profile_picture
                ]
            ], 200);
        }
    }
}
