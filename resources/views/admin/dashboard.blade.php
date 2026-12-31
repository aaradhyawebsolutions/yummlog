@extends('layouts.admin')

@section('title', 'Admin Dashboard - YummLog')

@section('page-title', 'Dashboard')

@push('styles')
<style>
    /* Dashboard summary cards */
    .admin-stat-card {
        text-align: center;
        padding: 1.25rem;
        height: 100%;
    }
    .admin-stat-card i {
        font-size: 2rem;
        color: var(--violet);
    }
    .admin-stat-card h2 {
        margin: .5rem 0;
    }
</style>
@endpush

@section('content')
    {{-- Dashboard Section --}}
    <section id="dashboardSection">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="card-yl admin-stat-card">
                    <i class="bi bi-people"></i>
                    <h2>{{ $totalUsers }}</h2>
                    <div>Users</div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card-yl admin-stat-card">
                    <i class="bi bi-images"></i>
                    <h2>{{ $totalImages }}</h2>
                    <div>Generated Images</div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card-yl admin-stat-card">
                    <i class="bi bi-flag"></i>
                    <h2>0</h2>
                    <div>Reports</div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card-yl admin-stat-card">
                    <i class="bi bi-activity"></i>
                    <h2>{{ $totalActivity }}</h2>
                    <div>Activities</div>
                </div>
            </div>
        </div>
    </section>
@endsection