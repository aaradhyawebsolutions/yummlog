@extends('layouts.app')

@section('title', ($loginType === 'admin' ? 'Admin Login' : 'Login') . ' - YummLog')

@section('description', 'Log in to YummLog to post your feelings as images.')

@section('keywords', 'YummLog login, sign in, social image wall')

@section('content')

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <form method="POST" action="{{ $loginType === 'admin' ? route('admin.login.store') : route('login.store') }}" class="panel p-4 slide-in">
                @csrf
                @if ($loginType === 'admin')
                    <h1 class="h3 text-center">Admin Login</h1>
                @else
                    <h1 class="h3 text-center">Welcome back</h1>
                @endif

                @if (session('status'))
                    <div class="alert alert-success mt-3">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Email -->
                <label for="email" class="mt-3">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" autocomplete="username" required autofocus>
                @error('email')
                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                @enderror

                <!-- Password -->
                <label for="password" class="mt-3">Password</label>
                <input type="password" id="password" name="password" class="form-control" autocomplete="current-password" required>
                @error('password')
                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                @enderror

                <!-- Login Button -->
                <button type="submit" class="btn btn-yl w-100 mt-3">Login</button>

                <!-- User/Admin Links -->
                @if ($loginType === 'admin')
                    <p class="text-center small mt-3 mb-0">Not an admin? <a href="{{ route('login') }}">User Login</a></p>
                @else
                    <p class="text-center small mt-3 mb-0">New here? <a href="{{ route('register') }}">Register</a></p>
                    <p class="text-center small mt-2 mb-0">Are you an admin? <a href="{{ route('admin.login') }}">Admin Login</a></p>
                @endif

                <!-- Forgot Password -->
                @if (Route::has('password.request'))
                    <p class="text-center small mt-3 mb-0"><a href="{{ route('password.request') }}">Forgot Password?</a></p>
                @endif
            </form>
        </div>
    </div>
</main>

@endsection