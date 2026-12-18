@extends(auth()->user()->hasRole('Admin') ? 'layouts.admin' : 'layouts.user')

@section('title', 'My Profile')

@section('page-title', 'My Profile')

@section('content')
    <div class="container py-4">
        {{-- Profile Card --}}
        <div class="card-yl p-4 mb-4">
            <div class="text-center mb-4">
                <div class="mb-2"><i class="bi bi-person-circle text-violet-500" style="font-size: 65px;"></i></div>
                <h4 class="mb-1">{{ auth()->user()->name }}</h4>
                <span class="badge bg-primary-subtle text-primary fw-normal">
                    {{ auth()->user()->getRoleNames()->implode(', ') }}
                </span>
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
                            <small class="text-muted">Role</small>
                            <div>{{ auth()->user()->getRoleNames()->implode(', ') }}</div>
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