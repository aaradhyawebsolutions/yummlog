@extends('layouts.user')

@section('title', 'Edit Post | YummLog')

@section('page-title', 'Images')

@section('content')
    <div class="card-yl p-4">
        <h4 class="mb-3">Edit</h4>
        <form action="{{ route('posts.update', $post->id) }}" method="POST" id="editPostForm">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="description" class="form-label"><i class="bi bi-magic"></i> Update a feeling</label>
                <textarea name="description" id="description" class="form-control" rows="5" maxlength="1000" required>{{ old('description', $post->description) }}</textarea>
                @error('description')
                    <p class="text-danger small mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="btn btn-yl"><i class="bi bi-check-circle"></i> Update</button>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        // Edit Post Form Validation
        $('#editPostForm').validate({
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
    });
</script>
@endpush