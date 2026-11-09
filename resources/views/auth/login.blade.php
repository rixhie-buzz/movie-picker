<x-guest-layout>
    <div style="background-color: #ffffff; border: 1px solid #fde68a; border-radius: 32px; box-shadow: 0 20px 25px -5px rgba(245, 158, 11, 0.05); padding: 40px 32px;" class="w-full max-w-md mx-auto">
        
        <!-- Header Brand / Title -->
        <div class="text-center mb-8">
            <span class="text-4xl">🎬</span>
            <h2 class="font-black text-2xl tracking-wider text-amber-900 uppercase mt-2">NextUP</h2>
            <p class="text-sm text-gray-600 mt-1">Log in to your account</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" class="font-bold text-amber-900" />
                <x-text-input id="email" style="border-color: #fde68a;" class="block mt-1 w-full rounded-2xl focus:border-amber-500 focus:ring-amber-500 bg-amber-50/20 py-3 px-4" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" class="font-bold text-amber-900" />

                <x-text-input id="password" style="border-color: #fde68a;" class="block mt-1 w-full rounded-2xl focus:border-amber-500 focus:ring-amber-500 bg-amber-50/20 py-3 px-4"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" style="border-color: #fde68a;" class="rounded text-amber-600 shadow-sm focus:ring-amber-500" name="remember">
                    <span class="ms-2 text-sm text-gray-600 font-semibold">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-between mt-6">
                @if (Route::has('password.request'))
                    <a class="underline text-sm font-semibold text-amber-800/70 hover:text-amber-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500" href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif

                <button type="submit" style="background-color: #fef3c7; border: 1px solid #fde68a; color: #b45309;" class="px-6 py-3 rounded-full font-extrabold text-sm shadow-sm hover:bg-amber-100 transition-all flex items-center justify-center gap-2">
                    🔑 Log in
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>