@extends('layouts.app')

@section('title', 'Register - Join YummLog')

@section('description', 'Create a free YummLog account to turn your feelings into images and share them.')

@section('keywords', 'YummLog register, sign up, create account, feelings image')

@section('content')

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <form method="POST" action="{{ route('register') }}" class="panel p-4 slide-in">
                @csrf
                <h1 class="h3 text-center">Create your account</h1>

                <!-- Name -->
                <label for="name" class="mt-3">Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" autocomplete="name" required autofocus>
                @error('name')
                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                @enderror

                <!-- Email -->
                <label for="email" class="mt-3">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" autocomplete="username" required>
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

                <!-- Register Button -->
                <button type="submit" class="btn btn-yl w-100 mt-3">Register</button>

                <p class="text-center small mt-3 mb-0">Already a member? <a href="{{ route('login') }}">Login</a></p>
            </form>
        </div>
    </div>
</main>

@endsection