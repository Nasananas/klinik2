<section>
    <form method="post" action="{{ route('password.update') }}" class="mt-3">
        @csrf
        @method('put')

        <div class="mb-3">
            <label class="form-label">Current Password</label>
            <input type="password" name="current_password" class="form-control">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="text-danger small mt-1" />
        </div>

        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="password" class="form-control">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="text-danger small mt-1" />
        </div>

        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="text-danger small mt-1" />
        </div>

        <button class="btn btn-primary px-4">Save</button>

        @if (session('status') === 'password-updated')
            <span class="text-success small ms-2">Saved.</span>
        @endif
    </form>
</section>
