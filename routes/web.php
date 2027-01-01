<?php

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;
use App\Models\ImageGeneration;
use App\Http\Controllers\ImageLikeController;
use App\Http\Controllers\ReportController;

// Public page

Route::get('/', function () {
    // $images = ImageGeneration::with('user')->where('is_public', true)->latest()->get();
    
    $userId = Auth::id();

    $images = ImageGeneration::query()
        ->with('user:id,name,display_name,profile_image')
        ->where('is_public', true)
        ->where('is_published', true)
        ->withCount('likes')
        ->withExists([
            'likes as is_liked' => function ($query) use ($userId) {
                $query->where('users.id', $userId);
            }
        ])
        ->withExists([
            'reports as is_reported' => function ($query) use ($userId) {
                $query->where('user_id', $userId);
            }
        ])
        ->orderByDesc('id')
        ->cursorPaginate(20);

    return view('home', compact('images'));
});

// Terms and condition
Route::view('/terms-and-conditions', 'terms-and-conditions')->name('terms');
// Privacy Policy
Route::view('/privacy-policy', 'privacy-policy')->name('privacy');

// User Dashboard
Route::middleware(['auth', 'verified', 'role:User'])->group(function () {
    Route::get('/dashboard', [PostController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/images', [PostController::class, 'images'])->name('dashboard.images');
    Route::post('/images/{image}/report', [ReportController::class, 'store'])->name('images.report');
});

Route::middleware(['auth', 'role:User'])->group(function () {
    Route::post('/images/{id}/toggle-status', [PostController::class, 'toggleImageStatus'])->name('images.toggle');
});

// Admin Dashboard
Route::middleware(['auth', 'verified', 'role:Admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin/images', [AdminController::class, 'images'])->name('admin.images');
    Route::get('/admin/activities', function() {
        return view('admin.activities');
    })->name('admin.activities');
    Route::get('/admin/reported', [AdminController::class, 'reported'])->name('admin.reported');
});

Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::post('/admin/users/{user}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('admin.users.toggle');
    Route::post('/admin/images/{image}/toggle-status', [AdminController::class, 'toggleImageStatus'])->name('admin.images.toggle');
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
    ])->middleware('throttle:50,1440') 
      ->name('image.generate');

});

Route::post(
    '/images/{image}/like',
    [ImageLikeController::class, 'update']
)->middleware(['auth', 'verified', 'throttle:60,1'])
 ->name('images.like');

require __DIR__.'/auth.php';
