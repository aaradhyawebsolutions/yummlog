<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | YummLog</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/3.1.8/css/dataTables.dataTables.min.css" />
</head>
<body>
    <h1>User Dashboard</h1>
    <!-- Logged in user name -->
    <h3>Welcome, {{ auth()->user()->name }}!</h3>
    <form action="{{ route('logout') }}" method="post">
        @csrf 
        <button type="submit">Logout</button>
    </form>
    <hr>
    <!-- Success message -->
    @if (session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <!-- Add description form -->
    <h3>Add description</h3>
    <form action="{{ route('posts.store') }}" method="post" id="addPostForm">
        @csrf 
        <div>
            <textarea name="description" cols="50" rows="4" placeholder="Write your description here..." maxlength="1000" required>{{ old('description') }}</textarea>
            @error('description')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>
        <br>
        <button type="submit">Post</button>
    </form>
    <hr>

    <!-- Posts table -->
    <h3>Your Posts Description</h3>

    <table id="postsTable" border="1" cellpadding="10" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Description</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $post->description }}</td>
                    <td>{{ $post->created_at->format('d-m-Y h:i A') }}</td>
                    <td>
                        <a href="{{ route('posts.edit', $post->id) }}">Edit</a>
                        <form action="{{ route('posts.destroy', $post->id) }}" method="post" style="display: inline;">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure you want to delete this post?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-4.1.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.22.1/jquery.validate.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#addPostForm').validate({
                rules: {
                    description: {
                        required: true,
                        maxlength: 1000,
                    },
                    messages: {
                        required: "Please enter your description.",
                        maxlength: "Description cannot exceed 1000 characters."
                    }
                }
            });
        });
    </script>
    <!-- Datatables Js and initilization -->
    <script src="https://cdn.datatables.net/3.1.8/js/dataTables.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#postsTable').DataTable();
        });
    </script>
</body>
</html>