<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post | YummLog</title>
</head>
<body>
    <h1>Edit Description</h1>
    <form action="{{ route('posts.update', $post->id) }}" method="post" id="editPostForm">
        @csrf 
        @method('PUT')
        <div>
            <label for="description">Description</label>
            <br>
            <textarea name="description" id="description" cols="30" rows="4" maxlength="1000" required>{{ old('description', $post->description) }}</textarea>
            @error('description')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>
        <br>
        <button type="submit">Update</button>
        <a href="{{ route('dashboard') }}">Cancel</a>
    </form>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-4.1.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.22.1/jquery.validate.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#editPostForm').validate({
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
</body>
</html>