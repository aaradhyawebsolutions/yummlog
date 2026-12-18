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
    <section id="dashboardSection">
        <h4 class="mb-3">Welcome, {{ auth()->user()->name }}!</h4>
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card-yl user-stat-card">
                    <i class="bi bi-images"></i>
                    <h2 class="my-2">{{ $posts->count() }}</h2>
                    <div>Total Posts</div>
                </div>
            </div>
        </div>

        {{-- Add Post Form --}}
        <div class="card-yl p-4">
            <h5 class="h5"><i class="bi bi-magic"></i> Create from a feeling</h5>
            <form action="{{ route('posts.store') }}" method="POST" id="addPostForm">
                @csrf
                <div class="mb-3">
                    <textarea name="description" id="description" class="form-control" rows="3" maxlength="1000" placeholder="eg. calm like a sunrise over a sea" required>{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-danger small mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="btn btn-yl">Post to Wall</button>
            </form>
        </div>
    </section>

    {{-- Images / Posts Section --}}
    <section id="imagesSection" style="display: none;">
        <div class="row g-3">
            @forelse ($posts as $post)
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <div class="card-yl user-post-card">
                        {{-- Description --}}
                        <p class="user-post-description mb-3">{{ $post->description }}</p>

                        {{-- Post Date --}}
                        <div class="user-post-meta mb-3">
                            <i class="bi bi-calendar3"></i> {{ $post->created_at->format('d-m-Y h:i A') }}
                        </div>

                        {{-- Post Status --}}
                        <div class="mb-3">
                            @if ($post->is_published)
                                <span class="badge rounded-pill bg-success-subtle text-success fw-normal">Published</span>
                            @else
                                <span class="badge rounded-pill bg-danger-subtle text-danger fw-normal">Unpublished</span>
                            @endif
                        </div>

                        {{-- Edit and Delete --}}
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-yl user-action"><i class="bi bi-pencil"></i> Edit</a>
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-secondary user-action"><i class="bi bi-trash"></i> Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="panel p-4 text-center">
                        You haven't created any posts yet.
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

        // Sidebar Navigation
        $('#menu a[data-sec]').on('click', function (e) {
            e.preventDefault();
            let section = $(this).data('sec');
            $('section[id$="Section"]').hide();
            $('#' + section + 'Section').show();
            $('#menu a[data-sec]').removeClass('active');
            $(this).addClass('active');
            $('#title').text($(this).text().trim());
        });
    });
</script>

@endpush