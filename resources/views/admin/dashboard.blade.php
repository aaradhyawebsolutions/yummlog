@extends('layouts.admin')

@section('title', 'YummLog Admin')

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
    /* Post cards */
    .admin-post-card {
        height: 100%;
        padding: 1rem;
        overflow-wrap: anywhere;
    }
    .admin-post-description {
        min-height: 65px;
        white-space: pre-wrap;
        margin-bottom: 1rem;
    }
    .admin-post-meta {
        font-size: .82rem;
        color: #64748b;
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

    {{-- Dashboard Section --}}
    <section id="dashboardSection">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="card-yl admin-stat-card">
                    <i class="bi bi-people"></i>
                    <h2>{{ $users->count() }}</h2>
                    <div>Users</div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card-yl admin-stat-card">
                    <i class="bi bi-images"></i>
                    <h2>{{ $images->count() }}</h2>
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
                    <h2>0</h2>
                    <div>Activities</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Users Section --}}
    <section id="usersSection" style="display: none;">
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


    {{-- Images Section --}}
    <section id="imagesSection" style="display: none;">
        <div class="row g-3">
            @forelse ($images as $image)
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <div class="card-yl admin-post-card" id="admin-image-{{ $image->id }}">
                        {{-- Author --}}
                        <div class="mb-2"><strong>{{ $image->user->name }}</strong> - {{ $image->caption }}</div>

                        {{-- Image --}}
                        <img src="{{ asset('storage/'.$image->image_path) }}" alt="Generated Image" class="img-fluid rounded mb-3" style="width: 100%; height: 180px; object-fit:contain;">

                        {{-- Post Date --}}
                        <div class="admin-post-meta mb-2"><i class="bi bi-calendar3"></i> {{ $image->created_at->format('d-m-Y') }}</div>

                        {{-- Image posted status --}}
                        <div class="mb-3">
                            <span id="admin-user-status-{{ $image->id }}" class="badge rounded-pill {{ $image->is_public ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} fw-normal">
                                {{ $image->is_public ? 'Posted by user' : 'Not Posted by user' }}
                            </span>
                            <span id="admin-publish-status-{{ $image->id }}" class="badge rounded-pill {{ $image->is_published ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} fw-normal">
                                {{ $image->is_published ? 'Published' : 'Unpublished' }}
                            </span>
                        </div>

                        {{-- Publish / Unpublish --}}
                        <button type="button" class="btn btn-yl admin-action toggle-admin-image" data-url="{{ route('admin.images.toggle', $image->id) }}" data-token="{{ csrf_token() }}" data-image-id="{{ $image->id }}">
                            {{ $image->is_published ? 'Unpublish':'Publish' }}
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="panel p-4 text-center">No images available.</div>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Activities Section --}}
    <section id="activitiesSection" style="display: none;">
        <div class="panel p-4">
            <h4>Activities</h4>
            <p class="text-muted mb-0">Activity tracking will be implemented in a later step.</p>
        </div>
    </section>

    {{-- Reported Section --}}
    <section id="reportedSection" style="display: none;">
        <div class="panel p-4">
            <h4>Reported Posts</h4>
            <p class="text-muted mb-0">Post reporting will be implemented in a later step.</p>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        // Initialize Users DataTable
        $('#usersTable').DataTable();

        // Sidebar section navigation
        $('#menu a[data-sec]').on('click', function (e) {
            e.preventDefault();
            let section = $(this).data('sec');
            $('section[id$="Section"]').hide();
            $('#' + section + 'Section').show();
            $('#menu a[data-sec]').removeClass('active');
            $(this).addClass('active');
            $('#title').text($(this).text().trim());
            // Adjust DataTable when Users section becomes visible
            if (section === 'users') {
                $('#usersTable').DataTable().columns.adjust();
            }
        });
    });
</script>
<script>
    document.querySelectorAll('.toggle-admin-image').forEach(function (button) {
        button.addEventListener('click', async function () {
            button.disabled = true;
            try {
                const response = await fetch(button.dataset.url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': button.dataset.token
                    }
                });
                const data = await response.json();
                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Unable to update image status.');
                }
                const imageId = button.dataset.imageId;
                button.textContent = data.is_published ? 'Unpublish' : 'Publish';
                const status = document.getElementById('admin-publish-status-' + imageId);
                status.textContent = data.is_published ? 'Published' : 'Unpublished';
                status.className = data.is_published ? 'badge rounded-pill bg-success-subtle text-success fw-normal' : 'badge rounded-pill bg-danger-subtle text-danger fw-normal';
            } catch (error) {
                alert(error.message);
            } finally {
                button.disabled = false;
            }
        });
    });
</script>
@endpush