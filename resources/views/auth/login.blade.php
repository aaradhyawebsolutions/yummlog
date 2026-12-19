<!DOCTYPE html>
<html>
<head>
    <title>
        {{ $loginType === 'admin' ? 'Admin Login' : 'User Login' }} | YummLog
    </title>
</head>
<body>
    <h1>YummLog</h1>

    @if ($loginType === 'admin')
        <h2>Admin Login</h2>
    @else
        <h2>User Login</h2>
    @endif

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ $loginType === 'admin' ? route('admin.login.store') : route('login.store') }}">
        @csrf
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Remember Me</label>
        </div>

        <br>

        <button type="submit">Login</button>
    </form>

    @if ($loginType === 'admin')
        <p>Not an admin?<a href="{{ route('login') }}">User Login</a></p>
    @else
        <p>Don't have an account?<a href="{{ route('register') }}">Register</a></p>
        <p>Are you an admin?<a href="{{ route('admin.login') }}">Admin Login</a></p>
    @endif

    @if (Route::has('password.request'))
        <p><a href="{{ route('password.request') }}">Forgot Password?</a></p>
    @endif
</body>
</html>