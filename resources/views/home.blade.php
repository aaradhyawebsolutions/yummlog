@extends('layouts.app')

@section('title', 'YummLog - Turn Your Feelings Into Images | Social Image Wall')

@section('description', 'YummLog is a social platform where you describe your feelings, generate unique images and share them on a wall. Let people speak their mind.')

@section('keywords', 'YummLog, feelings to image, AI image generator, social media wall, share emotions, mood art, Mumbai India')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('content')

<!-- Hero Section -->
@guest
<header class="hero">
    <div class="container">
        <div class="row align-items-center g-4">

            <!-- Left Side Content -->
            <div class="col-lg-6 slide-in">
                <h1>Let people <span class="hl">speak their mind</span>.</h1>
                <p class="mt-3 text-slate-600">Describe how you feel, watch it turn into an image, and post it on the <strong>YummLog</strong> wall.</p>
                <ul class="list-unstyled mt-3">
                    <li><i class="bi bi-chat-heart text-pink-500"></i> Type a feeling</li>
                    <li><i class="bi bi-stars text-violet-500"></i> Generate unique art</li>
                    <li><i class="bi bi-share text-sky-500"></i> Share it with friends</li>
                </ul>
                <a href="#create" class="btn btn-yl">Start creating</a>

                @guest
                    <a href="{{ route('register') }}" class="btn btn-outline-secondary rounded-pill">Join free</a>
                @endguest

                @auth
                    @if(auth()->user()->hasRole('User'))
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary rounded-pill">My Dashboard</a>
                    @elseif(auth()->user()->hasRole('Admin'))
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill">Admin Dashboard</a>
                    @endif
                @endauth
            </div>

            <!-- Right Side Create Panel -->
            <div class="col-lg-6 fade-in">
                <div class="panel p-4" id="create">
                    <h2 class="h4"><i class="bi bi-magic"></i> Create from a feeling</h2>
                    <!-- <div class="d-flex gap-3 align-items-center mt-3 flex-wrap">
                        <button id="gen" class="btn btn-yl">Generate</button>
                        <img id="preview" class="art-preview d-none" alt="Generated feeling image">
                    </div> -->
                    
                    @auth
                        @if(auth()->user()->hasRole('User'))
                            <form action="{{ route('posts.store') }}" method="POST">
                                @csrf
                                <textarea name="description" class="form-control mt-2" rows="4" placeholder="e.g. calm like a sunrise over the sea" maxlength="1000" required>{{ old('description') }}</textarea>
                                @error('description')
                                    <small class="text-danger d-block mt-2">{{ $message }}</small>
                                @enderror
                                <button type="submit" class="btn btn-yl mt-3">Post to wall</button>
                            </form>
                        @elseif(auth()->user()->hasRole('Admin'))
                            <p class="mt-3">You are logged in as Admin.</p>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-yl mt-2">Go to Admin Dashboard</a>
                        @endif
                    @else
                        <textarea id="feeling" class="form-control mt-2" rows="3" placeholder="e.g. calm like a sunrise over the sea"></textarea>
                        <p class="text-muted small mt-2">Please login to share your feelings.</p>
                        <a href="{{ route('login') }}" class="btn btn-yl mt-2">Login to Generate</a>
                    @endauth

                    <p class="text-muted small mt-3 mb-0">Image generation is not connected yet. You can currently share your feelings as text.</p>
                </div>
            </div>

        </div>
    </div>
</header>
@endguest

<!-- YummLog Wall -->
<section class="container py-5" id="wall">
    <h2 class="text-center mb-4">The YummLog Wall</h2>
    <div class="row g-4">
        @forelse ($images as $image)
            <div class="col-sm-6 col-lg-4" id="post-{{ $image->id }}">
                <article class="card-yl post">
                    <!-- Image -->
                    <img src="{{ asset('storage/'.$image->image_path) }}" alt="YummLog image" style="height: 300px; object-fit:contain;">

                    <!-- Image caption and username -->
                    <p class="px-3 pt-3 mb-0"><strong>{{ $image->user->name }}</strong> - {{ $image->caption }}</p>

                    <!-- Like, Share and Report buttons -->
                    <div class="bar">
                        <div>
                            <button type="button" class="ibtn" aria-label="Like"><i class="bi bi-heart"></i></button>
                            <button type="button" class="ibtn" aria-label="Share"><i class="bi bi-share"></i></button>
                        </div>

                        <button type="button" class="ibtn rep" aria-label="Report"><i class="bi bi-flag"></i></button>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="panel p-4">
                    <i class="bi bi-chat-heart fs-1 text-violet-500"></i>
                    <h3 class="mt-3">No images available yet.</h3>
                    <p class="text-muted mb-0">Be the first to share your feelings!</p>
                </div>
            </div>
        @endforelse
    </div>
</section>

<!-- Features Section -->
<section class="container py-4">
    <div class="row g-4 text-center">
        <div class="col-md-4"><div class="card-yl p-4 reveal fold show"><i class="bi bi-emoji-smile fs-1 text-pink-500"></i><h3>Express freely</h3><p>Your <strong>feelings</strong> become visual stories.</p></div></div>
        <div class="col-md-4"><div class="card-yl p-4 reveal fold show"><i class="bi bi-people fs-1 text-violet-500"></i><h3>Connect</h3><p>Like, share and discover other <strong>moods</strong>.</p></div></div>
        <div class="col-md-4"><div class="card-yl p-4 reveal fold show"><i class="bi bi-shield-check fs-1 text-sky-500"></i><h3>Stay safe</h3><p>Report content, admins <strong>review</strong> quickly.</p></div></div>
    </div>
</section>

@endsection