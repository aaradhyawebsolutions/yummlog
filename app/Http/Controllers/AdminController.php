<?php

namespace App\Http\Controllers;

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

        return view('admin.dashboard', compact('users', 'posts'));
    }
}
