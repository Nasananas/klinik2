<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-3">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
                   class="form-control" required>
            <x-input-error :messages="$errors->get('name')" class="text-danger small mt-1" />
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                   class="form-control" required>
            <x-input-error :messages="$errors->get('email')" class="text-danger small mt-1" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-muted small">
                        Your email is unverified.
                        <button form="send-verification" class="btn btn-link p-0 small">Resend Verification</button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="text-success small">A new verification link has been sent.</p>
                    @endif
                </div>
            @endif
        </div>

        <button class="btn btn-primary px-4">Save</button>

        @if (session('status') === 'profile-updated')
            <span class="text-success small ms-2">Saved.</span>
        @endif
    </form>
</section>
