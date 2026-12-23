@extends('layouts.app')

@section('title', 'Verify Email - YummLog')

@section('description', 'Verify your YummLog email address to start sharing your feelings.')

@section('keywords', 'YummLog verify email, email verification')

@section('content')

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="panel p-4 slide-in">
                <h1 class="h3 text-center">Verify your email</h1>

                <p class="small mt-3">
                    {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
                </p>

                @if (session('status') == 'verification-link-sent')
                    <div class="alert alert-success mt-3">
                        {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf

                    <button type="submit" class="btn btn-yl w-100 mt-3">
                        {{ __('Resend Verification Email') }}
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="btn btn-link text-decoration-none small w-100 mt-3">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

@endsection
