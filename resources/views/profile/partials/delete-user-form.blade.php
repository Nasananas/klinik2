<section class="mt-2">
    <button class="btn btn-danger" 
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
        Delete Account
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-3">
            @csrf
            @method('delete')

            <p class="mb-2">Are you sure you want to delete your account?</p>

            <div class="mb-3">
                <input type="password" name="password"
                       placeholder="Password" class="form-control">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="text-danger small mt-1" />
            </div>

            <div class="text-end">
                <button type="button" class="btn btn-secondary" x-on:click="$dispatch('close')">Cancel</button>
                <button class="btn btn-danger ms-2">Delete</button>
            </div>
        </form>
    </x-modal>
</section>
