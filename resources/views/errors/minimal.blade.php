@extends('layouts.app')

@section('title', 'Error - YummLog')

@section('content')
    <div class="error-page">
        <div class="error-card">

            <div class="error-code">
                @yield('code') !
            </div>

            <h2 class="error-heading">
                @yield('message')
            </h2>

            <p class="error-description">
                @yield('description')
            </p>

            <a href="{{ url('/') }}" class="btn btn-yl error-home-btn">
                <i class="bi bi-house-door me-2"></i>Back to Home
            </a>

        </div>
    </div>
@endsection

@push('styles')
    <style>
        .error-page {
            min-height: 50vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 10px;
        }
        .error-card {
            width: 100%;
            max-width: 600px;
            padding: 50px 30px;
            text-align: center;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
        }
        .error-code {
            font-size: 80px;
            font-weight: 700;
            line-height: 1.2;
            color: #ff0000;
            margin-bottom: 15px;
        }
        .error-heading {
            font-size: 26px;
            font-weight: 600;
            color: #8b5cf6;
            margin-bottom: 15px;
        }
        .error-description {
            font-size: 16px;
            color: #000000a6;
            line-height: 1.7;
            margin-bottom: 30px;
        }
        .error-home-btn {
            padding: 12px 28px;
            border-radius: 8px;
            text-decoration: none;
        }

        @media (max-width: 576px) {
            .error-card {
                padding: 35px 20px;
            }
            .error-code {
                font-size: 70px;
            }
            .error-heading {
                font-size: 23px;
            }
        }
    </style>
@endpush