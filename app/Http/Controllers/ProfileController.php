<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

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
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Upload or update the user's profile photo.
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        // Validate the uploaded image
        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,jpg,png,webp|max:1024',
        ]);
        $user = $request->user();

        // Generate a unique filename
        $file = $request->file('profile_image');
        $filename = Str::uuid() . '.' . $file->extension();

        // Store the new profile image
        $path = $file->storeAs('profile-images', $filename, 'public');

        // Save the new image path in the database
        $oldImage = $user->profile_image;
        $user->profile_image = $path;
        $user->save();

        // Delete the previous image after successful update
        if ($oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return Redirect::route('profile.edit')->with('success', 'Profile photo updated successfully.');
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

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
