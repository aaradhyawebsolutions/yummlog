<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'YummLog')</title>

    <meta name="description" content="@yield('description', 'YummLog - Let people speak their mind.')">
    <meta name="keywords" content="@yield('keywords', 'YummLog, feelings, social wall')">
    <meta name="robots" content="index,follow">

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

    <!-- Custom CSS -->
    <link href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" rel="stylesheet">

    @stack('styles')
</head>

<body>

    @include('partials.header')

    @yield('content')

    @include('partials.footer')

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
