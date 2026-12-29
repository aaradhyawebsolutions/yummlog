<?php

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;
use App\Models\ImageGeneration;
use App\Http\Controllers\ImageLikeController;

// Public page

Route::get('/', function () {
    // $images = ImageGeneration::with('user')->where('is_public', true)->latest()->get();
    
    $userId = Auth::id();

    $images = ImageGeneration::query()
        ->with('user:id,name,profile_image')
        ->withCount('likes')
        ->withExists([
            'likes as is_liked' => function ($query) use ($userId) {
                $query->where('users.id', $userId);
            }
        ])
        ->orderByDesc('id')
        ->cursorPaginate(10);

    return view('home', compact('images'));
});

// Terms and condition
Route::view('/terms-and-conditions', 'terms-and-conditions')->name('terms');
// Privacy Policy
Route::view('/privacy-policy', 'privacy-policy')->name('privacy');

// User Dashboard
Route::get('/dashboard', [PostController::class, 'index'])->middleware(['auth', 'verified', 'role:User'])->name('dashboard');

Route::middleware(['auth', 'role:User'])->group(function () {
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    Route::post('/images/{id}/toggle-status', [PostController::class, 'toggleImageStatus'])->name('images.toggle');
});

// Admin Dashboard
Route::get('/admin/dashboard', [AdminController::class, 'index'])->middleware(['auth', 'verified', 'role:Admin'])->name('admin.dashboard');

Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::post('/admin/users/{user}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('admin.users.toggle');
    Route::post('/admin/posts/{post}/toggle-status', [AdminController::class, 'togglePostStatus'])->name('admin.posts.toggle');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/image-generator', [
        ImageController::class, 'index'
    ])->name('image.index');

    // Route to handle image generation requests with throttling. One user can create only one image per day (1440 minutes).
    Route::post('/generate-image', [
        ImageController::class, 'generate'
    ])->middleware('throttle:5,1440') 
      ->name('image.generate');

});

Route::post(
    '/images/{image}/like',
    [ImageLikeController::class, 'update']
)->middleware(['auth', 'verified', 'throttle:60,1'])
 ->name('images.like');

require __DIR__.'/auth.php';
