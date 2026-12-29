<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;
use App\Models\ImageGeneration;

// Public page shows images which posted by both admin and user if one of them unpost it the image will not be visible on home page.
Route::get('/', function () {
    $images = ImageGeneration::with('user')->where('is_public', true)->where('is_published', true)->latest()->get();
    return view('home', compact('images'));
});
// Terms and condition
Route::view('/terms-and-conditions', 'terms-and-conditions')->name('terms');

// User Dashboard
Route::get('/dashboard', [PostController::class, 'index'])->middleware(['auth', 'verified', 'role:User'])->name('dashboard');

Route::middleware(['auth', 'role:User'])->group(function () {
    Route::post('/images/{id}/toggle-status', [PostController::class, 'toggleImageStatus'])->name('images.toggle');
});

// Admin Dashboard
Route::get('/admin/dashboard', [AdminController::class, 'index'])->middleware(['auth', 'verified', 'role:Admin'])->name('admin.dashboard');

Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::post('/admin/users/{user}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('admin.users.toggle');
    Route::post('/admin/images/{image}/toggle-status', [AdminController::class, 'toggleImageStatus'])->name('admin.images.toggle');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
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

require __DIR__.'/auth.php';
