<aside class="side">
    <div class="p-3 brand text-white">
        <img src="{{ asset('assets/images/logo_4.png') }}" alt="YummLog logo">Admin
    </div>

    <nav id="menu">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}"><i class="bi bi-people"></i> Users</a>
        <a href="{{ route('admin.images') }}" class="{{ request()->routeIs('admin.images') ? 'active' : '' }}"><i class="bi bi-images"></i> Images</a>
        <a href="{{ route('admin.activities') }}" class="{{ request()->routeIs('admin.activities') ? 'active' : '' }}"><i class="bi bi-activity"></i> Activities</a>
        <a href="{{ route('admin.reported') }}" class="{{ request()->routeIs('admin.reported') ? 'active' : '' }}"><i class="bi bi-flag"></i> Reported</a>
        <a href="{{ url('/') }}"><i class="bi bi-house"></i> Back to site</a>
    </nav>
</aside>