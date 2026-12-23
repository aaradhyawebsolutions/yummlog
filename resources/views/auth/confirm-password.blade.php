@extends('layouts.app')

@section('title', 'Confirm Password - YummLog')

@section('description', 'Confirm your YummLog password to continue securely.')

@section('keywords', 'YummLog confirm password, secure area')

@section('content')

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <form method="POST" action="{{ route('password.confirm') }}" class="panel p-4 slide-in">
                @csrf

                <h1 class="h3 text-center">Confirm your password</h1>

                <p class="small mt-3">
                    {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
                </p>

                <!-- Password -->
                <label for="password" class="mt-3">Password</label>
                <input type="password" id="password" name="password" class="form-control" autocomplete="current-password" required>
                @error('password')
                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                @enderror

                <button type="submit" class="btn btn-yl w-100 mt-3">Confirm</button>
            </form>
        </div>
    </div>
</main>

@endsection
