<section>
    <header class="mb-6">
        <h2 class="text-xl font-black text-amber-900 tracking-tight">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 font-medium">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" class="font-bold text-amber-900" />
            <x-text-input id="name" name="name" type="text" style="border-color: #fde68a;" class="mt-1 block w-full rounded-2xl focus:border-amber-500 focus:ring-amber-500 bg-amber-50/20 py-3 px-4 shadow-sm" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" class="font-bold text-amber-900" />
            <x-text-input id="email" name="email" type="email" style="border-color: #fde68a;" class="mt-1 block w-full rounded-2xl focus:border-amber-500 focus:ring-amber-500 bg-amber-50/20 py-3 px-4 shadow-sm" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-amber-900/80 font-medium">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm font-bold text-amber-900 hover:text-amber-700 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-semibold text-sm text-amber-700">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" style="background-color: #fef3c7; border: 1px solid #fde68a; color: #b45309;" class="px-6 py-3 rounded-full font-extrabold text-sm shadow-sm hover:bg-amber-100 transition-all flex items-center justify-center gap-2">
                💾 {{ __('Save') }}
            </button>
        </div>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-bold text-amber-800"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>