@extends('layouts.user')

@section('title', 'YummLog User Dashboard')

@section('page-title', 'Dashboard')

@push('styles')
<style>
    .user-stat-card {
        padding: 1.25rem;
        text-align: center;
    }
    .user-stat-card i {
        font-size: 2rem;
        color: var(--violet);
    }
</style>
@endpush

@section('content')

    {{-- Dashboard Section --}}
    <section id="dashboard">
        <h4 class="mb-3">Welcome, {{ auth()->user()->name }}!</h4>
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <a href="{{ route('dashboard.images') }}" class="text-decoration-none text-reset d-block">
                <div class="card-yl user-stat-card">
                    <i class="bi bi-images"></i>
                    <h2 class="my-2">{{ $totalImages }}</h2>
                    <div>Total Image Posts</div>
                </div>
                </a>
            </div>
        </div>
    </section>

@endsection