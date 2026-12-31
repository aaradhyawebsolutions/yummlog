@extends(auth()->user()->hasRole('Admin') ? 'layouts.admin' : 'layouts.user')

@section('title', 'My Profile')

@section('page-title', 'My Profile')

@section('content')
    <div class="container py-4">
        {{-- Profile Card --}}
        <div class="card-yl p-4 mb-4">
            <div class="text-center mb-4">
                {{-- Profile Image --}}
                @if($user->profile_image)
                    <img src="{{ asset('storage/'.$user->profile_image) }}" alt="Profile Photo" class="rounded-circle mb-2" style="width: 100px; height: 100px; object-fit:cover; border: 3px solid #8b5cf6; padding: 3px;">
                @else
                    <div class="mb-2"><i class="bi bi-person-circle text-violet-500" style="font-size: 65px;"></i></div>
                @endif
                <h4 class="mb-1">{{ auth()->user()->name }}</h4>
                @if(auth()->user()->hasRole('Admin'))
                    <span class="badge bg-violet-500 text-white fw-normal">
                        {{ auth()->user()->getRoleNames()->implode(', ') }}
                    </span>
                @endif
            </div>
            <hr>
            <div class="row g-3">
                {{-- Name --}}
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-person fs-4"></i>
                        <div>
                            <small class="text-muted">Name</small>
                            <div>{{ auth()->user()->name }}</div>
                        </div>
                    </div>
                </div>

                {{-- Email --}}
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-envelope fs-4"></i>
                        <div>
                            <small class="text-muted">Email</small>
                            <div>{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                </div>

                {{-- Role --}}
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-shield-check fs-4"></i>
                        <div>
                            <small class="text-muted">Display Name</small>
                            <div>{{ auth()->user()->display_name }}</div>
                        </div>
                    </div>
                </div>

                {{-- Joined Date --}}
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-calendar fs-4"></i>
                        <div>
                            <small class="text-muted">Joined</small>
                            <div>{{ auth()->user()->created_at->format('d-m-Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Upload Profile Photo --}}
        <div class="card-yl p-4 mb-4">
            <h5 class="mb-3"><i class="bi bi-camera me-2"></i>Profile Photo</h5>
            <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="profile_image" class="form-label">Choose Profile Photo</label>
                    <input type="file" name="profile_image" id="profile_image" class="form-control" accept="image/jpeg,image/png,image/webp" required>
                    <small class="text-muted">Allowed formats: JPG, JPEG, PNG and WEBP. Maximum size: 1 MB.</small>
                    @error('profile_image')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-yl"><i class="bi bi-upload me-1"></i>Upload Photo</button>
            </form>
        </div>

        {{-- Update Profile Information --}}
        <div class="card-yl p-4 mb-4">
            @include('profile.partials.update-profile-information-form')
        </div>

        {{-- Change Password --}}
        <div class="card-yl p-4 mb-4" id="change-password">
            @include('profile.partials.update-password-form')
        </div>

        {{-- Delete Account --}}
        <div class="card-yl p-4">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
@endsection