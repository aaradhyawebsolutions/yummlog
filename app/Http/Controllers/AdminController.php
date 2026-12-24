<?php

namespace App\Http\Controllers;

use App\Models\ImageGeneration;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Display admin dashboard
    public function index() {
        $users = User::where('id', '!=', auth()->id())->whereHas('roles', function ($query) {
            $query->where('name','User');
        })->latest()->get();

        $posts = Post::with('user')->latest()->get();
        $images = ImageGeneration::with('user')->latest()->get();

        return view('admin.dashboard', compact('users', 'posts', 'images'));
    }

    // Activate or Deactivate User
    public function toggleUserStatus(User $user) {
        // Only allow changing normal users status, not for admin.
        if(!$user->hasRole('User')) {
            abort(404);
        }
        $user->is_active = !$user->is_active;
        $user->save();
        return redirect()->route('admin.dashboard')->with('success', 'User status updated successfully');
    }

    // Publish or Unpublic post
    public function togglePostStatus(Post $post) {
        $post->is_published = !$post->is_published;
        $post->save();
        return redirect()->route('admin.dashboard')->with('success', 'Post status updated successfully');
    }
}
