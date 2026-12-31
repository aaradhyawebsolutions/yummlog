<section>
    <header class="mb-4">
        <h5 class="mb-2"><i class="bi bi-person-lines-fill me-2 text-violet-500"></i>Profile Information</h5>
        <p class="text-muted small mb-0">Update your account's profile information and email address.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="display_name" class="form-label">Display Name</label>
            <input id="display_name" name="display_name" type="text" class="form-control" value="{{ old('display_name', $user->display_name) }}" required autofocus autocomplete="display_name">
            @error('display_name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3">
                    <p class="text-muted small mb-2">Your email address is unverified.</p>
                    <button form="send-verification" class="btn btn-outline-secondary btn-sm">Resend Verification Email</button>
                    @if (session('status') === 'verification-link-sent')
                        <p class="text-success small mt-2 mb-0">A new verification link has been sent to your email address.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3 flex-wrap">
            <button type="submit" class="btn btn-yl"><i class="bi bi-check-circle me-1"></i>Save Changes</button>
            @if (session('status') === 'profile-updated')
                <span class="text-success small"><i class="bi bi-check-circle me-1"></i>Saved successfully.</span>
            @endif
        </div>
    </form>
</section>
