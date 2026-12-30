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
                <div class="mt-3">
                    <button type="button" id="postGeneratedImage" class="btn btn-yl" data-token="{{ csrf_token() }}">Post Image</button>
                    <span id="generatedImageStatus" class="badge bg-warning-subtle text-warning ms-2">Not Posted</span>
                </div>
            </div>
        </div>

        {{-- User Generated Images --}}
        <div class="row g-3 mt-3">
            @forelse ($images as $item)
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <div class="card-yl user-post-card">
                        {{-- Image --}}
                        <img src="{{ asset('storage/'.$item->image_path) }}" alt="Generated Image" class="img-fluid rounded mb-3" style="width: 100%; height: 180px; object-fit:contain;">
                        <p>{{ $item->caption }}</p>

                        {{-- Created_at Date --}}
                        <div class="user-post-meta mb-3">
                            <i class="bi bi-calendar3"></i> {{ $item->created_at->format('d-m-Y h:i A') }}
                        </div>

                        {{-- Image posted status --}}
                        <div class="mb-3">
                            <span id="user-status-{{ $item->id }}" class="badge rounded-pill {{ $item->is_public ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} fw-normal">
                                {{ $item->is_public ? 'Posted' : 'Not Posted' }}
                            </span>
                            <span class="badge rounded-pill {{ $item->is_published ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} fw-normal">
                                {{ $item->is_published ? 'Approved' : 'Not approved by admin' }}
                            </span>
                        </div>

                        {{-- Post and Unpost button --}}
                        <button type="button" class="btn btn-outline-secondary user-action toggle-image-status" data-url="{{ route('images.toggle', $item->id) }}" data-token="{{ csrf_token() }}" data-image-id="{{ $item->id }}">
                            {{ $item->is_public ? 'Unpost':'Post' }}
                        </button>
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
        
        const postButton = document.getElementById('postGeneratedImage');
        postButton.dataset.imageId = data.data.image_generation_id;
        postButton.dataset.url = "{{ url('/images') }}/" + data.data.image_generation_id + "/toggle-status";
        postButton.textContent = 'Post Image';
        document.getElementById('generatedImageStatus').textContent = 'Not Posted';

        result.classList.remove('d-none');

    } catch (error) {

        errorBox.textContent = error.message;
        errorBox.classList.remove('d-none');

    } finally {

        // button.disabled = false;
        loading.classList.add('d-none');

    }

});

async function toggleUserImage(button) {
    button.disabled = true;
    try {
        const response = await fetch(button.dataset.url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': button.dataset.token
            }
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Unable to update image status.');
        }

        const imageId = button.dataset.imageId;
        const status = document.getElementById('user-status-' + imageId);

        button.textContent = data.is_public ? 'Unpost' : 'Post';

        if (status) {
            status.textContent = data.is_public ? 'Posted' : 'Not Posted';
            status.className = data.is_public ? 'badge rounded-pill bg-success-subtle text-success fw-normal' : 'badge rounded-pill bg-danger-subtle text-danger fw-normal';
        }
        const previewButton = document.getElementById('postGeneratedImage');
        if (button.id === 'postGeneratedImage') {
            document.getElementById('generatedImageStatus').textContent = data.is_public ? 'Posted' : 'Not Posted';
        }
    } catch (error) {
        alert(error.message);
    } finally {
        button.disabled = false;
    }
}

document.querySelectorAll('.toggle-image-status').forEach(function (button) {
    button.addEventListener('click', function () {
        toggleUserImage(button);
    });
});

document.getElementById('postGeneratedImage').addEventListener('click', function () {
    toggleUserImage(this);
});
</script>

@endpush