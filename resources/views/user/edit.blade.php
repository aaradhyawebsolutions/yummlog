<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post | YummLog</title>
</head>
<body>
    <h1>Edit Description</h1>
    <form action="{{ route('posts.update', $post->id) }}" method="post">
        @csrf 
        @method('PUT')
        <div>
            <label for="description">Description</label>
            <br>
            <textarea name="description" id="description" cols="30" rows="4" required>{{ old('description', $post->description) }}</textarea>
            @error('description')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>
        <br>
        <button type="submit">Update</button>
        <a href="{{ route('dashboard') }}">Cancel</a>
    </form>
</body>
</html>