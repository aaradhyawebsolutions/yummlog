<div class="d-flex align-items-center gap-3 mb-3">
  <button id="burger" class="btn btn-outline-secondary" aria-label="Toggle menu"><i class="bi bi-list fs-5"></i></button>
    <h1 class="h4 m-0 me-auto" id="title">
        @yield('page-title', 'Dashboard')
    </h1>

    <div class="dropdown">
        <button class="btn btn-light border rounded-pill d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false" aria-label="User menu">
            <i class="bi bi-person-circle fs-5 text-violet-500"></i>
            <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
            <i class="bi bi-chevron-down small"></i>
        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow">
            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person"></i> View Profile</a></li>
            <li><a class="dropdown-item" href="{{ route('profile.edit') }}#change-password"><i class="bi bi-key"></i> Change Password</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                </form>
            </li>
        </ul>
    </div>
</div>