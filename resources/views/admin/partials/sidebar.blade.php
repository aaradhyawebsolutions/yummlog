<aside class="side">
    <div class="p-3 brand text-white">
        <img src="{{ asset('assets/images/logo_4.png') }}" alt="YummLog logo">Admin
    </div>

    <nav id="menu">
        <a href="#dashboard" data-sec="dashboard" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="#users" data-sec="users"><i class="bi bi-people"></i> Users</a>
        <a href="#images" data-sec="images"><i class="bi bi-images"></i> Images</a>
        <a href="#activities" data-sec="activities"><i class="bi bi-activity"></i> Activities</a>
        <a href="#reported" data-sec="reported"><i class="bi bi-flag"></i> Reported</a>
        <a href="{{ url('/') }}"><i class="bi bi-house"></i> Back to site</a>
    </nav>
</aside>