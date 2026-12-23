@extends('layouts.app')

@section('title', 'Reset Password - YummLog')

@section('description', 'Reset your YummLog password to regain access to your account.')

@section('keywords', 'YummLog reset password, password reset')

@section('content')

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <form method="POST" action="{{ route('password.store') }}" class="panel p-4 slide-in">
                @csrf

                <h1 class="h3 text-center">Reset your password</h1>

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email Address -->
                <label for="email" class="mt-3">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $request->email) }}" autocomplete="username" required autofocus>
                @error('email')
                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                @enderror

                <!-- Password -->
                <label for="password" class="mt-3">Password</label>
                <input type="password" id="password" name="password" class="form-control" autocomplete="new-password" required>
                @error('password')
                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                @enderror

                <!-- Confirm Password -->
                <label for="password_confirmation" class="mt-3">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" required>
                @error('password_confirmation')
                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                @enderror

                <button type="submit" class="btn btn-yl w-100 mt-3">Reset Password</button>
            </form>
        </div>
    </div>
</main>

@endsection
