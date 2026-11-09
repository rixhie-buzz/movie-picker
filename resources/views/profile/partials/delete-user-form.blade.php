<section class="space-y-6">
    <header class="mb-6">
        <h2 class="text-xl font-black text-amber-900 tracking-tight">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 font-medium">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <!-- Main Delete Trigger Button (Red-Tinted Theme Variant) -->
    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        style="background-color: #fee2e2; border: 1px solid #fca5a5; color: #b91c1c;"
        class="px-6 py-3 rounded-full font-extrabold text-sm shadow-sm hover:bg-red-100 transition-all flex items-center justify-center gap-2"
    >
        🗑️ {{ __('Delete Account') }}
    </button>

    <!-- Styled Modal -->
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" style="background-color: #ffffff; border: 1px solid #fde68a; border-radius: 32px;" class="p-8">
            @csrf
            @method('delete')

            <div class="text-center sm:text-left mb-6">
                <span class="text-3xl">⚠️</span>
                <h2 class="text-xl font-black text-amber-900 tracking-tight mt-2">
                    {{ __('Are you sure you want to delete your account?') }}
                </h2>

                <p class="mt-2 text-sm text-gray-600 font-medium">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                </p>
            </div>

            <div class="mt-6">
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    style="border-color: #fde68a;"
                    class="mt-1 block w-full rounded-2xl focus:border-amber-500 focus:ring-amber-500 bg-amber-50/20 py-3 px-4 shadow-sm"
                    placeholder="{{ __('Password') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-8 flex items-center justify-end gap-3">
                <!-- Cancel Button -->
                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    style="background-color: #ffffff; border: 1px solid #fde68a; color: #b45309;"
                    class="px-6 py-3 rounded-full font-extrabold text-sm shadow-sm hover:bg-amber-50 transition-all"
                >
                    {{ __('Cancel') }}
                </button>

                <!-- Confirm Delete Button -->
                <button
                    type="submit"
                    style="background-color: #fee2e2; border: 1px solid #fca5a5; color: #b91c1c;"
                    class="px-6 py-3 rounded-full font-extrabold text-sm shadow-sm hover:bg-red-100 transition-all flex items-center gap-2"
                >
                    🗑️ {{ __('Delete Account') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>