<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'YummLog User Dashboard')</title>
    <meta name="robots" content="noindex,nofollow">

    <link rel="icon" href="{{ asset('assets/images/logo_4.png') }}" type="image/svg+xml">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <!-- <script src="https://cdn.tailwindcss.com/3.4.17"></script> -->
    <!-- <script>
        tailwind.config = {
            corePlugins: {
                preflight: false
            }
        }
    </script> -->

    <!-- YummLog CSS -->
    <link href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" rel="stylesheet">

    @stack('styles')
</head>

<body class="bg-light">
    <div class="adm">
        @include('user.partials.sidebar')
        <div class="adm-main">
            @include('user.partials.topbar')
            @yield('content')
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.22.1/jquery.validate.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
    <script>
        $(document).ready(function() {
            $('#burger').on('click', function() {
                if ($(window).width() >= 992) {
                    $('body').toggleClass('collapsed');
                } else {
                    $('body').toggleClass('open');
                }
            });
        });
    </script>
</body>
</html>