@extends('layouts.admin')

@section('title', 'Manage Users - YummLog')

@section('page-title', 'Users')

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
        /* Smaller admin action buttons */
        .admin-action {
            font-size: .78rem;
            padding: .3rem .8rem;
            border-radius: 999px;
        }
    </style>
@endpush

@section('content')
    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Users Section --}}
    <section>
        <div class="table-responsive panel p-3">
            <table id="usersTable" class="table align-middle admin-users-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Joined At</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at->format('d-m-Y') }}</td>
                            <td>
                                @if ($user->is_active)
                                    <span class="badge rounded-pill bg-success-subtle text-success fw-normal">
                                        Active
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-danger-subtle text-danger fw-normal">
                                        Inactive
                                    </span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to change this user status?')">
                                    @csrf
                                    @if ($user->is_active)
                                        <button type="submit" class="btn btn-yl admin-action">Deactivate</button>
                                    @else
                                        <button type="submit" class="btn btn-outline-secondary admin-action">Activate</button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#usersTable').DataTable();
        });
    </script>
@endpush