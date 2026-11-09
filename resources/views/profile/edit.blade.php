<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl tracking-wider text-amber-900 uppercase">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Profile Information Card -->
            <div style="background-color: #ffffff; border: 1px solid #fde68a; border-radius: 32px; box-shadow: 0 20px 25px -5px rgba(245, 158, 11, 0.05); padding: 40px 32px;">
                @include('profile.partials.update-profile-information-form')
            </div>

            <!-- Update Password Card -->
            <div style="background-color: #ffffff; border: 1px solid #fde68a; border-radius: 32px; box-shadow: 0 20px 25px -5px rgba(245, 158, 11, 0.05); padding: 40px 32px;">
                @include('profile.partials.update-password-form')
            </div>

            <!-- Delete User Card -->
            <div style="background-color: #ffffff; border: 1px solid #fde68a; border-radius: 32px; box-shadow: 0 20px 25px -5px rgba(245, 158, 11, 0.05); padding: 40px 32px;">
                @include('profile.partials.delete-user-form')
            </div>

        </div>
    </div>
</x-app-layout>