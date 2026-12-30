<aside class="side">
    <div class="p-3 brand text-white">
        <img src="{{ asset('assets/images/logo_4.png') }}" alt="YummLog logo">User
    </div>

    <nav id="menu">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="{{ route('dashboard.images') }}" class="{{ request()->routeIs('dashboard.images') ? 'active' : '' }}"><i class="bi bi-images"></i> Images</a>
        <a href="{{ url('/') }}"><i class="bi bi-house"></i> Back to site</a>
    </nav>
</aside>