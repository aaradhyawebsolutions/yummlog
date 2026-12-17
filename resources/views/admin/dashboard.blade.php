<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | YummLog</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/3.1.8/css/dataTables.dataTables.min.css" />
</head>
<body>

    <h1>YummLog Admin Dashboard</h1>
    <h3>Welcome, {{ auth()->user()->name }}!</h3>
    <form action="{{ route('logout') }}" method="post">
        @csrf 
        <button type="submit">Logout</button>
    </form>
    <hr>

    <!-- Success Message -->
    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <!-- User Management -->
    <h2>User Management</h2>
    <table id="usersTable" border="1" cellpadding="10" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Registered At</th>
                <th>Account Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->created_at->format('d-m-Y') }}</td>
                    <td>
                        @if ($user->is_active)
                            Active
                        @else
                            Deactivated
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.users.toggle', $user->id) }}" method="post">
                            @csrf 
                            @if ($user->is_active)
                                <button type="submit" onclick="return confirm('Are you sure you want to deactivate this user?')">Deactivate</button>
                            @else
                                <button type="submit" onclick="return confirm('Are you sure you want to activate this user?')">Activate</button>
                            @endif
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No users found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <hr>

    <!-- Post Management -->
    <h2>Post Management</h2>
    <table id="adminPostsTable" border="1" cellpadding="10" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Author</th>
                <th>Description</th>
                <th>Posted At</th>
                <th>Post Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ $post->user->name }}</td>
                    <td>{{ $post->description }}</td>
                    <td>{{ $post->created_at->format('d-m-Y h:i A') }}</td>
                    <td>
                        @if ($post->is_published)
                            Published
                        @else
                            Unpublished
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.posts.toggle', $post->id) }}" method="post">
                            @csrf 
                            @if ($post->is_published)
                                <button type="submit" onclick="return confirm('Are you sure you want to unpublish this user?')">Unpublish</button>
                            @else
                                <button type="submit" onclick="return confirm('Are you sure you want to publish this user?')">Publish</button>
                            @endif
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No posts found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <hr>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-4.1.0.min.js"></script>
    <!-- Datatables Js and initilization -->
    <script src="https://cdn.datatables.net/3.1.8/js/dataTables.min.js"></script>
    <script>
        $(document).ready(function () {
            // User table
            $('#usersTable').DataTable();
            // Post table
            $('#adminPostsTable').DataTable();
        });
    </script>
</body>
</html>