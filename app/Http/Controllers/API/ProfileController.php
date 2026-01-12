<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User as Member;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // GET authenticated user profile
    public function profile(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    }

    // UPDATE profile
    public function updateProfile(Request $request)
    {
        $member = $request->user();

        $member->update($request->only([
            'FullName',
            'username',
            'email',
            'role',
            'gender',
            'address',
            'phone_number',
            'profile_picture'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data' => $member
        ]);
    }

    // CHANGE password
    public function changePassword(Request $request)
    {
        $request->validate([
            'oldPassword' => 'required|string',
            'newPassword' => 'required|string|min:6|confirmed'
        ]);

        if (!Hash::check($request->oldPassword, $request->user()->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Old password is incorrect'
            ], 401);
        }

        $request->user()->update([
            'password' => Hash::make($request->newPassword)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully'
        ]);
    }
}
