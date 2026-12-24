<?php

namespace App\Http\Controllers;

use App\Models\ImageGeneration;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Display post to logged in user
    public function index() {
        $posts = auth()->user()->posts()->latest()->get();
        $images = ImageGeneration::where('user_id', auth()->id())->latest()->get();
        return view('user.dashboard', compact('posts', 'images'));
    }

    // Save new post
    public function store(Request $request) {
        $request->validate([
            'description' => 'required|string|max:1000',
        ]);
        auth()->user()->posts()->create([
            'description' => $request->description,
        ]);
        return redirect()->route('dashboard')->with('success', 'Post added successfully!');
    }

    // Display edit post
    public function edit(Post $post) {
        $post = auth()->user()->posts()->findOrFail($post->id);
        return view('user.edit',compact('post'));
    }

    // Update existing post
    public function update(Request $request, Post $post) {
        $request->validate([
            'description' => 'required|string|max:1000',
        ]);
        $post = auth()->user()->posts()->findOrFail($post->id);
        $post->update([
            'description' => $request->description,
        ]);
        return redirect()->route('dashboard')->with('success', 'Post updated successfully!');
    }

    // Delete post
    public function destroy(Post $post) {
        $post = auth()->user()->posts()->findOrFail($post->id);
        $post->delete();
        return redirect()->route('dashboard')->with('success', 'Post deleted successfully!');
    }

    // Post/Unpost images to public home page
    public function toggleImageStatus($id) {
        $image = ImageGeneration::where('user_id', auth()->id())->findOrFail($id);
        $image->is_public = !$image->is_public;
        $image->save();
        return back()->with('success', 'Image status updated successfully.');
    }
}
