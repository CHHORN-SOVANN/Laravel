<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    // List all members
    public function index()
    {
        $users = User::all();
        if ($users->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Member Not Found'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'message' => 'Member retrieved successfully',
            'data' => $users
        ], 200);
    }

    // Show single member
    public function show(string $id)
    {
        $member = User::find($id);
        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Member not found'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'message' => 'Member retrieved successfully',
            'data' => $member
        ], 200);
    }

    // Create a new member
    public function store(Request $request)
    {
        $request->validate([
            'FullName' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:tbl_users,username',
            'email' => 'required|email|unique:tbl_users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:Admin,Librarian,Student',
            'gender' => 'required|in:Male,Female,Other',
            'status' => 'required|in:Active,Inactive',
            'profile_picture' => 'required|string',
        ]);

        $image_base64 = $request->profile_picture;

        if (preg_match('/^data:image\/(\w+);base64,/', $image_base64, $type)) {
            $extension = strtolower($type[1]);
            if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid image format. Only JPG, JPEG, PNG, GIF, and WebP are allowed.'
                ], 400);
            }
            $image_base64 = substr($image_base64, strpos($image_base64, ',') + 1);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Invalid image format.'
            ], 400);
        }

        $imageData = base64_decode($image_base64);
        if ($imageData === false) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to decode image.'
            ], 400);
        }

        $folder = 'Member/Pictures';
        if (!Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->makeDirectory($folder);
        }

        $fileName = Str::random(20) . '.' . $extension;
        $filePath = $folder . '/' . $fileName;
        Storage::disk('public')->put($filePath, $imageData);

        // Save member to DB
        $member = User::create([
            'FullName' => $request->FullName,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'gender' => $request->gender,
            'profile_picture' => $filePath,
            'date_of_birth' => $request->date_of_birth,
            'status' => $request->status,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Member created successfully',
            'data' => $member
        ], 201);
    }

    public function update(Request $request, string $user_id)
    {
        $member = User::where('user_id', $user_id)->first();

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Member not found'
            ], 404);
        }

        $request->validate([
            'FullName' => 'sometimes|string|max:255',
            'username' => 'sometimes|string|max:50|unique:tbl_users,username,' . $user_id . ',user_id',
            'email' => 'sometimes|email|unique:tbl_users,email,' . $user_id . ',user_id',
            'role' => 'sometimes|in:Admin,Librarian,Student',
            'gender' => 'sometimes|in:Male,Female,Other',
            'status' => 'sometimes|in:Active,Inactive',
            'profile_picture' => 'sometimes|string',
            'password' => 'nullable|string|min:6'
        ]);

        /* IMAGE */
        if ($request->filled('profile_picture')) {
            $image = $request->profile_picture;

            if (!preg_match('/^data:image\/(\w+);base64,/', $image, $type)) {
                return response()->json(['success' => false, 'message' => 'Invalid image format'], 400);
            }

            $extension = strtolower($type[1]);
            $image = substr($image, strpos($image, ',') + 1);
            $imageData = base64_decode($image);

            if ($member->profile_picture) {
                Storage::disk('public')->delete($member->profile_picture);
            }

            $path = 'Member/Pictures/' . Str::random(20) . '.' . $extension;
            Storage::disk('public')->put($path, $imageData);
            $member->profile_picture = $path;
        }

        if ($request->filled('password')) {
            $member->password = Hash::make($request->password);
        }

        if ($request->filled('date_of_birth')) {
            $member->date_of_birth = date('Y-m-d', strtotime($request->date_of_birth));
        }

        $member->fill($request->only([
            'FullName',
            'username',
            'email',
            'role',
            'gender',
            'status',
            'phone_number',
            'address'
        ]));

        $member->save();

        return response()->json([
            'success' => true,
            'message' => 'Member updated successfully',
            'data' => $member
        ]);
    }

    // Delete member
    public function destroy(string $id)
    {
        $member = User::find($id);
        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Member not found'
            ], 404);
        }

        // Delete profile picture
        if ($member->profile_picture) {
            Storage::disk('public')->delete($member->profile_picture);
        }

        $member->delete();

        return response()->json([
            'success' => true,
            'message' => 'Member deleted successfully'
        ], 200);
    }
}
