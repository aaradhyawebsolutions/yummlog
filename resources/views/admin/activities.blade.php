@extends('layouts.admin')

@section('title', 'Activities - YummLog')

@section('page-title', 'Activities')

@push('styles')
    <style>
        /* Users table: only bottom borders */
        .admin-users-table > :not(caption) > * > * {
            border: 0;
            border-bottom: 1px solid #e9e3f2;
            padding: .9rem .75rem;
        }
        .admin-users-table thead th {
            font-weight: 600;
            color: #475569;
            white-space: nowrap;
        }
    </style>
@endpush

@section('content')
    {{-- Activities Section --}}
    <section>
        <div class="table-responsive panel p-4">
            <table id="activitiesTable" class="table align-middle admin-activities-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Module</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>Date & Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activities as $activity)
                        <tr>
                            <td>{{ $activity->admin_name }}</td>
                            <td>{{ $activity->module }}</td>
                            <td>
                                @if (in_array($activity->action, ['Activated', 'Published']))
                                    <span class="badge rounded-pill bg-success-subtle text-success fw-normal">{{ $activity->action }}</span>
                                @else
                                    <span class="badge rounded-pill bg-danger-subtle text-danger fw-normal">{{ $activity->action }}</span>
                                @endif
                            </td>
                            <td>{{ $activity->description }}</td>
                            <td>{{ $activity->created_at->format('d-m-Y h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No activities available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#activitiesTable').DataTable();
        });
    </script>
@endpush