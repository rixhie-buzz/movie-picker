<section>
    <header>
        <h2 class="profile-card-heading">{{ __('Delete Account') }}</h2>
        <p class="profile-card-subtext">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <div class="profile-btn-row" style="margin-top: 0;">
        <button
            type="button"
            class="profile-delete-pill"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        >
            🗑️ {{ __('Delete Account') }}
        </button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" style="padding: 24px;">
            @csrf
            @method('delete')

            <h2 class="profile-card-heading">{{ __('Are you sure you want to delete your account?') }}</h2>
            <p class="profile-card-subtext">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            <div class="profile-input-block">
                <label for="password" class="profile-field-label">{{ __('Password') }}</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="profile-text-input"
                    placeholder="{{ __('Password') }}"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                <button type="button" class="profile-save-pill" x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </button>

                <button type="submit" class="profile-delete-pill">
                    {{ __('Delete Account') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>