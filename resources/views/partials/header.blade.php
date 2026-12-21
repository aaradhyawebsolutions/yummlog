<nav class="navbar navbar-expand-md">
    <div class="container">
        <a class="navbar-brand brand" href="{{ url('/') }}"><img src="{{ asset('assets/images/logo_4.png') }}" alt="YummLog logo">YummLog</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nv" aria-controls="nv" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nv">
            <ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
                <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/#wall') }}">Wall</a></li>
                @auth
                    @if(auth()->user()->hasRole('Admin'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">My Dashboard</a></li>
                    @endif
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-yl"><i class="bi bi-box-arrow-right"></i> Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="btn btn-yl" href="{{ route('register') }}">Register</a></li>
                @endauth
            </ul>

        </div>
    </div>
</nav>