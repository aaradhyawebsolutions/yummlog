@extends('layouts.app')

@section('title', 'Register - Join YummLog')

@section('description', 'Create a free YummLog account to turn your feelings into images and share them.')

@section('keywords', 'YummLog register, sign up, create account, feelings image')

@section('content')

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <form method="POST" action="{{ route('register') }}" class="panel p-4 slide-in">
                @csrf
                <h1 class="h3 text-center">Create your account</h1>

                <div class="row g-3">
                    <!-- Name -->
                    <div class="col-md-6">
                        <label for="name" class="mt-2">Name *</label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" autocomplete="name" required autofocus>
                        @error('name')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Display Name -->
                    <div class="col-md-6">
                        <label for="display_name" class="mt-2">Display Name *</label>
                        <input type="text" id="display_name" name="display_name" class="form-control" value="{{ old('display_name') }}" maxlength="255" required>
                        @error('display_name')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>
                
                    <!-- Email -->
                    <div class="col-md-12">
                        <label for="email" class="mt-2">Email *</label>
                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" autocomplete="username" required>
                        @error('email')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Date of birth -->
                    <div class="col-md-6">
                        <label for="date_of_birth" class="mt-2">Date of Birth *</label>
                        <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}" max="{{ date('Y-m-d') }}" required>
                        @error('date_of_birth')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Gender -->
                    <div class="col-md-6">
                        <label for="gender" class="mt-2">Gender *</label>
                        <select name="gender" id="gender" class="form-control" required>
                            <option value="">Select Gender</option>
                            <option value="Male" {{ old('gender') == 'Male'?'selected':'' }}>Male</option>
                            <option value="Female" {{ old('gender') == 'Female'?'selected':'' }}>Female</option>
                            <option value="Other" {{ old('gender') == 'Other'?'selected':'' }}>Other</option>
                        </select>
                        @error('gender')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="col-md-6">
                        <label for="password" class="mt-2">Password *</label>
                        <input type="password" id="password" name="password" class="form-control" autocomplete="new-password" required>
                        @error('password')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                        <div class="col-md-6">
                        <label for="password_confirmation" class="mt-2">Confirm Password *</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" required>
                        @error('password_confirmation')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="col-12 mt-2">
                        <div class="form-check">
                            <input type="checkbox" name="terms_accepted" id="terms_accepted" value="1" class="form-check-input" checked required>
                            <label for="terms_accepted" class="form-check-label">I agree to the <a href="{{ route('terms') }}" target="_blank">Terms & Conditions</a>.</label>
                        </div>
                        @error('terms_accepted')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Register Button -->
                    <div class="col-12 mt-2">
                        <button type="submit" class="btn btn-yl w-100">Register</button>
                    </div>
                </div>

                <p class="text-center small mt-3 mb-0">Already a member? <a href="{{ route('login') }}">Login</a></p>
            </form>
        </div>
    </div>
</main>

@endsection