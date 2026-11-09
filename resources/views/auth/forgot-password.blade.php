<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <button type="submit" style="background-color: #fef3c7; border: 1px solid #fde68a; color: #b45309;" class="px-6 py-3 rounded-full font-extrabold text-sm shadow-sm hover:bg-amber-100 transition-all flex items-center justify-center gap-2">
                ✉️ {{ __('Email Password Reset Link') }}
            </button>
        </div>
    </form>
</x-guest-layout>
