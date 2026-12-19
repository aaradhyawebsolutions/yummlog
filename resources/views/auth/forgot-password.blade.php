@extends('layouts.app')

@section('title', 'Forgot Password - YummLog')

@section('description', 'Reset your YummLog account password.')

@section('keywords', 'YummLog, forgot password, reset password')

@section('content')

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="panel p-4 slide-in">
                <h1 class="h3 text-center">Forgot your password?</h1>
                <p class="text-muted small mt-3">{{ __('No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}</p>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="alert alert-success mt-3">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <!-- Email -->
                    <label for="email" class="mt-3">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Enter your email" autocomplete="username" required autofocus>
                    @error('email')
                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-yl w-100 mt-3">Email Password Reset Link</button>
                </form>
            </div>
        </div>
    </div>
</main>

@endsection