<!DOCTYPE html>
<html>
<head>
    <title>Register | YummLog</title>
</head>
<body>

    <h1>YummLog</h1>
    <h2>Create Account</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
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
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
            @error('password_confirmation')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Register</button>

    </form>

    <p>Already have an account?<a href="{{ route('login') }}">User Login</a></p>

</body>
</html>