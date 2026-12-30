@extends('layouts.admin')

@section('title', 'Manage Images - YummLog')

@section('page-title', 'Images')

@push('styles')
    <style>
        /* Smaller admin action buttons */
        .admin-action {
            font-size: .78rem;
            padding: .3rem .8rem;
            border-radius: 999px;
        }
        /* Post cards */
        .admin-post-card {
            height: 100%;
            padding: 1rem;
            overflow-wrap: anywhere;
        }
        .admin-post-description {
            min-height: 65px;
            white-space: pre-wrap;
            margin-bottom: 1rem;
        }
        .admin-post-meta {
            font-size: .82rem;
            color: #64748b;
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

    {{-- Images Section --}}
    <section>
        <div class="row g-3">
            @forelse ($images as $image)
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <div class="card-yl admin-post-card" id="admin-image-{{ $image->id }}">
                        {{-- Author --}}
                        <div class="mb-2"><strong>{{ $image->user->name }}</strong> - {{ $image->caption }}</div>

                        {{-- Image --}}
                        <img src="{{ asset('storage/'.$image->image_path) }}" alt="Generated Image" class="img-fluid rounded mb-3" style="width: 100%; height: 180px; object-fit:contain;">

                        {{-- Post Date --}}
                        <div class="admin-post-meta mb-2"><i class="bi bi-calendar3"></i> {{ $image->created_at->format('d-m-Y') }}</div>

                        {{-- Image posted status --}}
                        <div class="mb-3">
                            <span id="admin-user-status-{{ $image->id }}" class="badge rounded-pill {{ $image->is_public ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} fw-normal">
                                {{ $image->is_public ? 'Posted by user' : 'Not Posted by user' }}
                            </span>
                            <span id="admin-publish-status-{{ $image->id }}" class="badge rounded-pill {{ $image->is_published ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} fw-normal">
                                {{ $image->is_published ? 'Published' : 'Unpublished' }}
                            </span>
                        </div>

                        {{-- Publish / Unpublish --}}
                        <button type="button" class="btn btn-yl admin-action toggle-admin-image" data-url="{{ route('admin.images.toggle', $image->id) }}" data-token="{{ csrf_token() }}" data-image-id="{{ $image->id }}">
                            {{ $image->is_published ? 'Unpublish':'Publish' }}
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="panel p-4 text-center">No images available.</div>
                </div>
            @endforelse
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.toggle-admin-image').forEach(function (button) {
            button.addEventListener('click', async function () {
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
                    button.textContent = data.is_published ? 'Unpublish' : 'Publish';
                    const status = document.getElementById('admin-publish-status-' + imageId);
                    status.textContent = data.is_published ? 'Published' : 'Unpublished';
                    status.className = data.is_published ? 'badge rounded-pill bg-success-subtle text-success fw-normal' : 'badge rounded-pill bg-danger-subtle text-danger fw-normal';
                } catch (error) {
                    alert(error.message);
                } finally {
                    button.disabled = false;
                }
            });
        });
    </script>
@endpush