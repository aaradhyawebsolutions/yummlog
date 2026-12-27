@extends('layouts.user')

@section('title', 'YummLog User Dashboard')

@section('page-title', 'Dashboard')

@push('styles')
<style>
    .user-stat-card {
        padding: 1.25rem;
        text-align: center;
    }
    .user-stat-card i {
        font-size: 2rem;
        color: var(--violet);
    }
    .user-post-card {
        height: 100%;
        padding: 1rem;
        overflow-wrap: anywhere;
    }
    .user-post-description {
        min-height: 65px;
        white-space: pre-wrap;
    }
    .user-post-meta {
        font-size: .82rem;
        color: #64748b;
    }
    .user-action {
        font-size: .78rem;
        padding: .3rem .8rem;
        border-radius: 999px;
    }
    .user-post-card .btn-yl {
        text-decoration: none;
    }
    .validation-error {
        color: #dc3545;
        font-size: .875rem;
        margin-top: .25rem;
    }
</style>
@endpush

@section('content')
    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Dashboard Section --}}
    <section id="dashboard" data-dashboard-section>
        <h4 class="mb-3">Welcome, {{ auth()->user()->name }}!</h4>
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <a href="#images" data-sec="images" class="text-decoration-none text-reset d-block">
                <div class="card-yl user-stat-card">
                    <i class="bi bi-images"></i>
                    <h2 class="my-2">{{ $images->count() }}</h2>
                    <div>Total Image Posts</div>
                </div>
                </a>
            </div>
        </div>
    </section>

    {{-- Images / Posts Section --}}
    <section id="images" data-dashboard-section style="display: none;">
        {{-- Add Post Form --}}
        <div class="card-yl p-4">
            <h5 class="h5"><i class="bi bi-magic"></i> Create from a feeling</h5>
            <form id="imageForm">
                @csrf
                <input type="hidden" name="size" value="1024x1024">
                <input type="hidden" name="quality" value="low">
                <div class="mb-3">
                    <textarea name="prompt" class="form-control mb-3" rows="5" maxlength="250" placeholder="Describe your feeling..." required></textarea>
                    <input name="caption" type="text" class="form-control mb-3" maxlength="50" placeholder="Write a short caption for your image...">
                </div>
                <button type="submit" id="generateBtn" class="btn btn-yl w-100">Generate Image</button>
            </form>

            <div id="loading" class="text-center mt-4 d-none" style="background: #FDF9FD;">
                             
                <img src="{{ asset('assets/images/animated_pink_purple_progress_bar.gif') }}" alt="Progress Bar" style="height: 100px; object-fit:contain; border: none;">
                <p class="mt-2">Generating your image. Please wait...</p>
            </div>

            <div id="errorMessage" class="alert alert-danger mt-3 d-none"></div>
                <div id="result" class="text-center mt-4 d-none">
                <img id="generatedImage" alt="Generated AI image" class="img-fluid rounded shadow-sm" style="width: 100%; max-width: 350px; height: 250px; object-fit:contain;">
            </div>

            <!-- <form action="{{ route('posts.store') }}" method="POST" id="addPostForm">
                @csrf
                <div class="mb-3">
                    <textarea name="description" id="description" class="form-control" rows="3" maxlength="1000" placeholder="eg. calm like a sunrise over a sea" required>{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-danger small mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="btn btn-yl">Post to Wall</button>
            </form> -->
        </div>

        {{-- User Posts/Images --}}
        <div class="row g-3 mt-3">
            @forelse ($posts->concat($images)->sortByDesc('created_at') as $item)
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <div class="card-yl user-post-card">
                        {{-- Image --}}
                        @if ($item instanceof \App\Models\ImageGeneration)
                            <img src="{{ asset('storage/'.$item->image_path) }}" alt="Generated Image" class="img-fluid rounded mb-3" style="width: 100%; height: 180px; object-fit:contain;">
                            <p>{{ $item->caption }}</p>
                        @else
                            <p class="user-post-description">{{ $item->description }}</p>
                        @endif

                        {{-- Post Date --}}
                        <div class="user-post-meta mb-3">
                            <i class="bi bi-calendar3"></i> {{ $item->created_at->format('d-m-Y h:i A') }}
                        </div>

                        {{-- Post Status (Here is public is decided to be shown or hide by user while published unpublished is decided by admin.) --}}
                        <div class="mb-3">
                        @if ($item instanceof \App\Models\ImageGeneration)
                            @if ($item->is_public)
                                <span class="badge rounded-pill bg-success-subtle text-success fw-normal">Post</span>
                            @else
                                <span class="badge rounded-pill bg-danger-subtle text-danger fw-normal">Unpost</span>
                            @endif
                        @else
                            @if ($item->is_published)
                                <span class="badge rounded-pill bg-success-subtle text-success fw-normal">Published</span>
                            @else
                                <span class="badge rounded-pill bg-danger-subtle text-danger fw-normal">Unpublished</span>
                            @endif
                        @endif
                        </div>

                        {{-- Edit, Delete, and Unpost --}}
                        <div class="d-flex align-items-center gap-2">
                        @if ($item instanceof \App\Models\ImageGeneration)
                            <form action="{{ route('images.toggle', $item->id) }}" method="POST">
                                @csrf
                                @if($item->is_public)
                                    <button type="submit" class="btn btn-outline-secondary user-action"><i class="bi bi-eye-slash"></i> Unpost</button>
                                @else
                                    <button type="submit" class="btn btn-outline-secondary user-action"><i class="bi bi-eye"></i> Post</button>
                                @endif
                            </form>
                        @else
                            <a href="{{ route('posts.edit', $item->id) }}" class="btn btn-yl user-action"><i class="bi bi-pencil"></i> Edit</a>
                            <form action="{{ route('posts.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-secondary user-action"><i class="bi bi-trash"></i> Delete</button>
                            </form>
                        @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="panel p-4 text-center">
                        You haven't created any images yet.
                    </div>
                </div>
            @endforelse
        </div>
    </section>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        // Add Post Form Validation
        $('#addPostForm').validate({
            rules: {
                description: {
                    required: true,
                    maxlength: 1000
                }
            },
            messages: {
                description: {
                    required: "Please enter your description.",
                    maxlength: "Description cannot exceed 1000 characters."
                }
            },
            errorElement: 'div',
            errorClass: 'validation-error'
        });

        function showDashboardSection(section) {
            $('section[data-dashboard-section]').hide();
            $('#' + section).show();
            $('#menu a[data-sec]').removeClass('active');
            $('#menu a[data-sec="' + section + '"]').addClass('active');
            $('#title').text($('#menu a[data-sec="' + section + '"]').text().trim());
        }

        // Sidebar Navigation
        $('#menu a[data-sec]').on('click', function (e) {
            e.preventDefault();
            showDashboardSection($(this).data('sec'));
        });

        // On click of total images card, navigate to images section
        $('#dashboard .card-yl').on('click', function () {
            showDashboardSection('images');
        });

        const initialSection = window.location.hash.substring(1);
        showDashboardSection(initialSection === 'images' ? 'images' : 'dashboard');
    });
</script>

<script>

const form = document.getElementById('imageForm');
const button = document.getElementById('generateBtn');
const loading = document.getElementById('loading');
const result = document.getElementById('result');
const errorBox = document.getElementById('errorMessage');

form.addEventListener('submit', async function (event) {

    event.preventDefault();

    button.disabled = true;
    loading.classList.remove('d-none');
    result.classList.add('d-none');
    errorBox.classList.add('d-none');

    try {

        const response = await fetch(
            "{{ route('image.generate') }}",
            {
                method: 'POST',
                headers: {
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            button.disabled = false;
            throw new Error(
                data.message || 'Image generation failed.'
            );
        }

        document.getElementById('generatedImage').src =
            data.data.url;

        result.classList.remove('d-none');

    } catch (error) {

        errorBox.textContent = error.message;
        errorBox.classList.remove('d-none');

    } finally {

        // button.disabled = false;
        loading.classList.add('d-none');

    }

});

</script>

@endpush