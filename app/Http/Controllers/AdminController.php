<?php

namespace App\Http\Controllers;

use App\Models\ImageGeneration;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Display admin dashboard
    public function index() {
        $totalUsers = User::whereHas('roles', function ($query) {
            $query->where('name','User');
        })->count();

        $totalImages = ImageGeneration::count();

        $totalReports = Report::count();

        return view('admin.dashboard', compact('totalUsers', 'totalImages', 'totalReports'));
    }

    // Display Users
    public function users() {
        $users = User::where('id', '!=', auth()->id())->whereHas('roles', function ($query) {
            $query->where('name','User');
        })->latest()->get();

        return view('admin.users', compact('users'));
    }

    // Display Images
    public function images() {
        $images = ImageGeneration::with('user')->latest()->get();
        return view('admin.images', compact('images'));
    }

    // Display reported images
    public function reported() {
        $reports = Report::with(['image.user', 'user'])->latest()->get();
        return view('admin.reported', compact('reports'));
    }

    // Activate or Deactivate User
    public function toggleUserStatus(User $user) {
        // Only allow changing normal users status, not for admin.
        if(!$user->hasRole('User')) {
            abort(404);
        }
        $user->is_active = !$user->is_active;
        $user->save();
        return redirect()->route('admin.users')->with('success', 'User status updated successfully');
    }

    // Admin Publish or Unpublic images posted by user
    public function toggleImageStatus(ImageGeneration $image) {
        $image->is_published = !$image->is_published;
        $image->save();
        return response()->json([
            'success' => true,
            'is_published' => $image->is_published,
            'message' => 'Image status updated successfully.',
        ]);
    }
}
