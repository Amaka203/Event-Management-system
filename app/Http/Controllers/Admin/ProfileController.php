<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function index()
    {
        return view('admin.profile.index');
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'profile_img' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'email' => 'required|email|max:225|unique:users,email,' . Auth::id(),
            'phone' => ['required', 'nullable'],
            'address' => ['required', 'nullable'],

        ], [
            'name.required' => 'Name field cannot be empty',
            'email.required' => 'Email field cannot be empty',
            'phone.required' => 'Phone field is required',
            'address.required' => 'Address field cannot be empty',
            'profile_img.required' => 'Image field is required',
            'profile_img.image' => 'file must be an image',
            'profile_img.mimes' => 'The image must be a PNG, JPG, or JPEG file.',

        ]);

        try {
            $user = Auth::user();
            $profile = $user->profile()->first() ?? new Profile(['user_id' => $user->id]);
            $imagePath = $profile->profile_image;

            if ($request->hasFile('profile_img')) {
                // Delete old image if exists
                if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }

                // Handle new image
                $image = $request->file('profile_img');
                $fileName = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('profile-images', $fileName, 'public');
            }

            // Update user info
            $user->update([
                'name' => $validated['name'],
                'email' =>  $validated['email'],
            ]);

            // Update or create profile
            $profile->fill([
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'profile_img' => $imagePath,
            ])->save();

            return redirect()->back()->with('success', 'Profile has been successfully updated');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ], [
            'current_password.required' => 'Current password is required',
        ]);

        try {
            $user = Auth::user();


            if (!Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect']);
            }

            // Update password
            $user->update([
                'password' => Hash::make($validated['new_password']),
            ]);

            return redirect()->route('admin.profile.index')->with('success', 'Password has been successfully updated');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to update password', $e->getMessage());
        }
    }
}
