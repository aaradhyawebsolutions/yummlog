<?php

namespace App\Http\Controllers;

use App\Models\ImageGeneration;
use Illuminate\Http\Request;

// The controller is named as Post because it was previosly storing post description but now since we generate images its used for image shown to user dashboard.
class PostController extends Controller
{
    // Display generated images to logged in user
    public function index() {
        $images = ImageGeneration::where('user_id', auth()->id())->latest()->get();
        return view('user.dashboard', compact('images'));
    }

    // User Post or Unpost images to public home page
    public function toggleImageStatus($id) {
        $image = ImageGeneration::where('user_id', auth()->id())->findOrFail($id);
        $image->is_public = !$image->is_public;
        $image->save();
        return response()->json([
            'success' => true,
            'is_public' => $image->is_public,
            'message' => 'Image status updated successfully.',
        ]);
    }
}
