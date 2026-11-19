<section>
    <header>
        <h2 class="profile-card-heading">{{ __('Update Password') }}</h2>
        <p class="profile-card-subtext">{{ __('Ensure your account is using a long, random password to stay secure.') }}</p>
    </header>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="profile-input-block">
            <label for="update_password_current_password" class="profile-field-label">{{ __('Current Password') }}</label>
            <input id="update_password_current_password" name="current_password" type="password" class="profile-text-input" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div class="profile-input-block">
            <label for="update_password_password" class="profile-field-label">{{ __('New Password') }}</label>
            <input id="update_password_password" name="password" type="password" class="profile-text-input" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div class="profile-input-block">
            <label for="update_password_password_confirmation" class="profile-field-label">{{ __('Confirm Password') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="profile-text-input" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="profile-btn-row">
            <button type="submit" class="profile-save-pill">💾 {{ __('Save') }}</button>

            @if (session('status') === 'password-updated')
                <p style="font-size: 13px; font-weight: 700; color: #b45309; margin: 0;">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>