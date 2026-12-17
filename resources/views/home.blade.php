<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YummLog | Where Moments Leave Their Feelings</title>
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #f2ece2;
            color: #1d1a20;
        }

        /* Header */
        header {
            text-align: center;
            padding: 35px 20px;
        }
        header h1 {
            font-size: 42px;
            margin-bottom: 12px;
        }
        header p {
            font-size: 17px;
            color: #a8431a;
        }

        /* Navigation Buttons */
        .navigation {
            margin-top: 25px;
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .navigation a {
            text-decoration: none;
            padding: 11px 22px;
            border-radius: 6px;
            background-color: #a8431a;
            color: white;
            font-size: 15px;
        }

        .navigation a:hover {
            background-color: #7a1f2b;
        }

        /* Dynamic Content Area */
        main {
            flex: 1;
            padding: 40px 20px;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px;
            background-color: #7a1f2b;
            color: white;
            font-size: 14px;
        }

        @media (max-width: 480px) {
            header h1 {
                font-size: 34px;
            }
            header p {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header>
        <h1>Yumm<span style="color: #a8431a;">Log</span></h1>
        <p>Where mortals leave their feelings.</p>

        <!-- Navigation -->
        <div class="navigation">
            <a href="{{ route('register') }}"><i class="fa-solid fa-user-plus"></i> Register</a>
            <a href="{{ route('login') }}"><i class="fa-solid fa-right-to-bracket"></i> User Login</a>
            <a href="{{ route('admin.login') }}"><i class="fa-solid fa-user-shield"></i> Admin Login</a>
        </div>
    </header>

    <!-- Dynamic Content Area -->
    <main>
        <!-- Dynamic post content -->
        <section>
            <h2>Posts</h2>
            @forelse($posts as $post)
                <div style="padding: 10px;">
                    <h3 style="color: #a8431a;">{{ $post->user->name }}</h3>
                    <p>{{ $post->description }}</p>
                    <small style="color: #383736;">Posted on: {{ $post->created_at->format('d-m-Y h:i A') }}</small>
                </div>
                <hr>
            @empty
                <p>No posts availavle yet. Be the first to share your post!</p>
            @endforelse
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 YummLog.com. All Rights Reserved.</p>
    </footer>

</body>
</html>