@extends('layouts.app')

@section('title', 'YummLog - Turn Your Feelings Into Images | Social Image Wall')

@section('description', 'YummLog is a social platform where you describe your feelings, generate unique images and share them on a wall. Let people speak their mind.')

@section('keywords', 'YummLog, feelings to image, AI image generator, social media wall, share emotions, mood art, Mumbai India')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

<style>
    .home-profile-photo {
        width: 40px !important;
        height: 40px !important;
        border-radius: 50% !important;
        object-fit: cover !important;
        display: block;
        flex-shrink: 0;
        border: 2px solid #8b5cf6;
        transition: transform 0.3s ease;
        position: relative;
        z-index: 1;
    }
    .home-profile-photo:hover {
        transform: scale(1.6);
        z-index: 10;
    }
    .home-profile-icon {
        font-size: 36px;
        flex-shrink: 0;
        color: #8b5cf6;
    }
</style>

@section('content')

<!-- Hero Section -->
@guest
<header class="hero">
    <div class="container">
        <div class="row align-items-center g-4">

            <!-- Left Side Content -->
            <div class="col-lg-6 slide-in">
                <h1>Where <span class="hl">mortals</span> leave their <span class="hl">feelings</span>.</h1>
                <p class="mt-3 text-slate-600">Describe how you feel, watch it turn into an image, and post it on the <strong>YummLog</strong> wall.</p>
                <ul class="list-unstyled mt-3">
                    <li><i class="bi bi-chat-heart text-pink-500"></i> Type a feeling</li>
                    <li><i class="bi bi-stars text-violet-500"></i> Generate unique art</li>
                    <li><i class="bi bi-share text-sky-500"></i> Share it with friends</li>
                </ul>
                <a href="{{ route('login') }}" class="btn btn-yl">Start creating</a>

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
                    
                </div>
            </div>

        </div>
    </div>
</header>
@endguest

<!-- YummLog Wall -->
<section class="container py-5" id="wall">
    <h2 class="text-center mb-4">The YummLog Wall</h2>
    {{-- Success/Error Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        @forelse ($images as $image)
            <div class="col-sm-6 col-lg-4" id="post-{{ $image->id }}">
                <article class="card-yl post">
                    <!-- Image -->
                    <img src="{{ asset('storage/'.$image->image_path) }}" alt="YummLog image" style="height: 300px; object-fit:contain;">

                    <!-- Profile photo, Image caption and username -->
                    <div class="d-flex align-items-center gap-2 px-3 pt-3">
                        @if ($image->user->profile_image)
                            <img src="{{ asset('storage/'.$image->user->profile_image) }}" alt="Profile Photo" class="home-profile-photo">
                        @else
                            <i class="bi bi-person-circle home-profile-icon"></i>
                        @endif
                        <p class="mb-0"><strong>{{ $image->user->display_name }}</strong> @if ($image->caption) - {{ $image->caption }} @endif</p>
                    </div>

                    <!-- Like, Share and Report buttons -->
                    <div class="bar">
                        <div>
                            <button type="button" 
                                class="ibtn like-button" 
                                data-url="{{ route('images.like', $image) }}"
                                data-liked="{{ $image->is_liked ? 1 : 0 }}"
                                aria-label="Like"
                                aria-pressed="{{ $image->is_liked ? 'true' : 'false' }}">

                                <i class="like-icon bi {{ $image->is_liked ? 'bi-heart-fill text-danger' : 'bi-heart text-secondary' }}"></i>

                                <span class="likes-count">
                                    {{ $image->likes_count }}
                                </span>
                            </button>
                            <button type="button" class="ibtn share-button" data-image-url="{{ asset('storage/'.$image->image_path) }}" data-share-url="{{ url('/') }}" aria-label="Share Image" title="Share Image"><i class="bi bi-share"></i></button>
                        </div>

                        @auth
                            @if(auth()->user()->hasRole('User'))
                                <button type="button" class="ibtn rep" style="{{ $image->is_reported ? 'color: #dc3545;' : '' }}" data-bs-toggle="modal" data-bs-target="#reportModal{{ $image->id }}" aria-label="Report Image" title="{{ $image->is_reported ? 'Reported' : 'Report Image' }}"><i class="bi bi-flag"></i></button>
                            @endif
                        @endauth
                    </div>
                </article>
            </div>
            <!-- Report Image Modal -->
            @if(auth()->check() && auth()->user()->hasRole('User'))
                <div class="modal fade" id="reportModal{{ $image->id }}" tabindex="-1" aria-labelledby="reportModalLabel{{ $image->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <form action="{{ route('images.report', $image) }}" method="post">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="reportModalLabel{{ $image->id }}"><i class="bi bi-flag me-2 text-danger"></i>Report Image</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <label for="reason{{ $image->id }}" class="form-label">Please tell us why you are reporting this image. <span class="text-danger">*</span></label>
                                    <input type="text" name="reason" id="reason{{ $image->id }}" class="form-control" minlength="2" maxlength="255" placeholder="Enter your reason..." required></input>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-yl">Submit Report</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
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

<script>
    document.addEventListener('click', async function (event) {

        const button = event.target.closest('.like-button');

        if (!button || button.disabled) return;

        const url = button.dataset.url;
        const liked = button.dataset.liked === '1';

        const icon = button.querySelector('.like-icon');
        const count = button.querySelector('.likes-count');

        button.disabled = true;

        try {

            if (!$('meta[name="csrf-token"]').length) {

                $('<meta>', {
                    name: 'csrf-token',
                    content: '{{ csrf_token() }}'
                }).appendTo('head');

            }

            const response = await fetch(url, {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content
                },

                body: JSON.stringify({
                    liked: !liked
                })

            });

            if (response.status === 401) {
                window.location.href = '/login';
                return;
            }

            if (!response.ok) {
                throw new Error('Unable to update like');
            }

            const data = await response.json();

            button.dataset.liked = data.is_liked ? '1' : '0';

            button.setAttribute(
                'aria-pressed',
                String(data.is_liked)
            );

            count.textContent = data.likes_count;

            icon.classList.toggle('bi-heart-fill', data.is_liked);
            icon.classList.toggle('bi-heart', !data.is_liked);

            icon.classList.toggle('text-danger', data.is_liked);
            icon.classList.toggle('text-secondary', !data.is_liked);

        } catch (error) {

            console.error(error);

        } finally {

            button.disabled = false;

        }

    });

    // Share Image
    document.addEventListener('click', async function (event) {
        const button = event.target.closest('.share-button');
        if (!button || button.disabled) return;
        button.disabled = true;
        try {
            // Get the image from its URL
            const response = await fetch(button.dataset.imageUrl);
            if (!response.ok) {
                throw new Error('Unable to load image.');
            }

            // Convert the image into a File object
            const blob = await response.blob();
            const imageFile = new File(
                [blob],
                'yummlog-image.webp',
                { type: blob.type }
            );

            // Prepare sharing information
            const shareData = {
                files: [imageFile],
                title: 'YummLog',
                text: 'Check out this image on YummLog!',
                url: button.dataset.shareUrl
            };

            // Check whether image sharing is supported
            if (navigator.canShare && navigator.canShare({ files: [imageFile] })) {
                await navigator.share(shareData);
            } else {
                alert('Image sharing is not supported in this browser or device.');
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                alert('Unable to share the image. Please try again.');
                console.error(error);
            }
        } finally {
            button.disabled = false;
        }
    });
</script>

@endsection