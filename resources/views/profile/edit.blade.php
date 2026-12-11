<x-app-layout>
    <x-slot name="header">
        <h2 class="font-sans font-bold text-xl text-carbon dark:text-[#F4F3EB] leading-tight">
            {{ __('Profile Settings') }}
        </h2>
    </x-slot>

    <div class="py-10 min-h-screen transition-colors duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="p-6 sm:p-8 ruled-card border border-[#9E9B8E] dark:border-desk-rule rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 ruled-card border border-[#9E9B8E] dark:border-desk-rule rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 ruled-card border border-[#9E9B8E] dark:border-desk-rule rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
