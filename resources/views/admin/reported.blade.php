@extends('layouts.admin')

@section('title', 'Reported Posts - YummLog')

@section('page-title', 'Reported Posts')

@push('styles')
    <style>
        .admin-report-card {
            height: 100%;
            padding: 1rem;
            overflow-wrap: anywhere;
        }
        .admin-report {
            font-size: .82rem;
            color: #64748b;
        }
    </style>
@endpush

@section('content')
    {{-- Reported Section --}}
    <section>
        <div class="row g-3">
            @forelse ($reports as $report)
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <div class="card-yl admin-report-card">
                        {{-- Image creator --}}
                        <div class="mb-2"><strong>Image Creator:</strong> {{ $report->image->user->name }}</div>

                        {{-- Reported Image --}}
                        <img src="{{ asset('storage/'.$report->image->image_path) }}" alt="Reported Image" class="img-fluid rounded mb-3" style="width: 100%; height: 180px; object-fit:contain;">

                        {{-- Reported By --}}
                        <div class="admin-report mb-2"><i class="bi bi-person me-1"></i><strong>Reported By:</strong> {{ $report->user->name }}</div>

                        {{-- Report Date --}}
                        <div class="admin-report mb-2"><i class="bi bi-calendar3 me-1"></i> {{ $report->created_at->format('d-m-Y h:i A') }}</div>

                        {{-- Reported Reason --}}
                        <div class="admin-report"><strong>Reason:</strong> {{ $report->reason }}</div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="panel p-4 text-center">No reports available.</div>
                </div>
            @endforelse
        </div>
    </section>
@endsection