<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\PasswordUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        
        // Define validation rules
        $validationRules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ];
        
        // Add role validation if user is admin and is updating someone else's profile
        // or if they're updating their own role (with proper permissions)
        if ($request->has('role') && $user->role === 'admin') {
            $validationRules['role'] = ['sometimes', 'in:user,admin'];
        }
        
        // Validate the request
        $validated = $request->validate($validationRules);

        // Handle profile photo if uploaded
        if ($request->hasFile('photo')) {
            $request->validate([
                'photo' => ['image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            ]);

            // Delete old photo if exists
            if ($user->profile_photo_path && Storage::disk('public')->exists($user->profile_photo_path)) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }

            // Store new photo
            $path = $request->file('photo')->store('profile-photos', 'public');
            $user->profile_photo_path = $path;
        }

        // Handle profile photo removal
        if ($request->has('remove_photo') && $request->remove_photo == '1') {
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
                $user->profile_photo_path = null;
            }
        }

        // Check if email is being changed
        if ($user->email !== $validated['email']) {
            $user->email_verified_at = null;
            $user->sendEmailVerificationNotification();
        }

        // Update user fields
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        
        // Only allow admins to update role, and prevent self-demotion
        if (isset($validated['role']) && $user->role === 'admin') {
            // Check if user is trying to change their own role
            if ($user->id === $request->user()->id) {
                return Redirect::route('profile.edit')
                    ->with('status', 'You cannot change your own role!')
                    ->with('type', 'error');
            }
            $user->role = $validated['role'];
        }

        $user->save();

        return Redirect::route('profile.edit')
            ->with('status', 'Profile updated successfully!')
            ->with('type', 'success');
    }

    /**
     * Update the user's profile photo.
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        $user = $request->user();

        // Delete old photo if exists
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        // Store new photo
        $path = $request->file('photo')->store('profile-photos', 'public');
        $user->profile_photo_path = $path;
        $user->save();

        return Redirect::route('profile.edit')
            ->with('status', 'Profile photo updated successfully!')
            ->with('type', 'success');
    }

    /**
     * Delete the user's profile photo.
     */
    public function deletePhoto(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
            $user->profile_photo_path = null;
            $user->save();
        }

        return Redirect::route('profile.edit')
            ->with('status', 'Profile photo removed successfully!')
            ->with('type', 'success');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        // Optionally logout from all devices
        // Auth::logoutOtherDevices($request->current_password);

        return Redirect::route('profile.edit')
            ->with('status', 'Password updated successfully!')
            ->with('type', 'success');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        // Delete profile photo if exists
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
    
    /**
     * Update user role (admin only).
     */
    public function updateRole(Request $request, $id): RedirectResponse
    {
        // Check if current user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'role' => ['required', 'in:user,admin'],
        ]);

        $user = User::findOrFail($id);
        
        // Prevent admin from changing their own role
        if ($user->id === Auth::id()) {
            return Redirect::back()
                ->with('status', 'You cannot change your own role!')
                ->with('type', 'error');
        }

        $user->role = $request->role;
        $user->save();

        return Redirect::back()
            ->with('status', "User role updated to {$request->role}!")
            ->with('type', 'success');
    }
    
    /**
     * Delete user account (admin only).
     */
    public function destroyUser(Request $request, $id): RedirectResponse
    {
        // Check if current user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $user = User::findOrFail($id);
        
        // Prevent admin from deleting themselves
        if ($user->id === Auth::id()) {
            return Redirect::back()
                ->with('status', 'You cannot delete your own account!')
                ->with('type', 'error');
        }

        // Delete profile photo if exists
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        $user->delete();

        return Redirect::back()
            ->with('status', 'User account deleted successfully!')
            ->with('type', 'success');
    }
}