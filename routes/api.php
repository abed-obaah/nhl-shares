<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

// Profile routes (protected)
Route::middleware(['auth:sanctum'])->group(function () {
    
    // Get user profile
    Route::get('/profile', function (Request $request) {
        $user = $request->user();
        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'profile_photo_url' => $user->profile_photo_url ?? null,
                'role' => $user->role, // Add role to response
                'email_verified_at' => $user->email_verified_at,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ]
        ]);
    });

    // Update profile
     Route::put('/profile', function (Request $request) {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'role' => 'sometimes|in:user,admin', // Add validation for role
        ]);

        // Check if email is being changed
        if ($user->email !== $validated['email']) {
            $user->email_verified_at = null;
            // Send new verification email
            $user->sendEmailVerificationNotification();
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        
        // Update role if provided (only admins can update role)
        if (isset($validated['role']) && $user->role === 'admin') {
            $user->role = $validated['role'];
        }

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old profile photo if exists
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }
            
            // Store new profile photo
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $user->profile_photo_path = $path;
        }

        $user->save();

        return response()->json([
            'message' => 'Profile updated successfully!',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'profile_photo_url' => $user->profile_photo_url,
                'role' => $user->role, // Include role in response
                'email_verified_at' => $user->email_verified_at,
                'requires_email_verification' => $user->email_verified_at === null,
            ]
        ]);
    });

    // Update password
    Route::put('/profile/password', function (Request $request) {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Verify current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'message' => 'Current password is incorrect.'
            ], 422);
        }

        // Update password
        $user->password = Hash::make($validated['password']);
        $user->save();

        // Revoke all tokens (logout from all devices)
        $user->tokens()->delete();

        return response()->json([
            'message' => 'Password updated successfully. Please log in again.'
        ]);
    });

    // Delete profile photo
    Route::delete('/profile/profile-photo', function (Request $request) {
        $user = $request->user();

        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
            $user->profile_photo_path = null;
            $user->save();
        }

        return response()->json([
            'message' => 'Profile photo removed successfully.',
            'user' => $user->fresh()
        ]);
    });

    // Delete account
    Route::delete('/profile', function (Request $request) {
        $user = $request->user();
        
        // Delete profile photo if exists
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }
        
        // Delete user tokens
        $user->tokens()->delete();
        
        // Delete user
        $user->delete();

        return response()->json([
            'message' => 'Account deleted successfully.'
        ]);
    });
});