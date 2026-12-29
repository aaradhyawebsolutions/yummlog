<section>
    <header class="mb-4">
        <h5 class="mb-2 text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Delete Account</h5>
        <p class="text-muted small">Once your account is deleted, all of its resources and data will be permanently deleted. This action cannot be undone.</p>
    </header>

    <form method="post" action="{{ route('profile.destroy') }}">
        @csrf
        @method('delete')
        <div class="mb-3">
            <label for="delete_password" class="form-label">Enter Your Password to Confirm</label>
            <input id="delete_password" name="password" type="password" class="form-control" placeholder="Enter your current password" autocomplete="current-password" required>
            @if ($errors->userDeletion->has('password'))
                <div class="text-danger small mt-1">{{ $errors->userDeletion->first('password') }}</div>
            @endif
        </div>
        <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i>Delete Account</button>
    </form>
</section>
