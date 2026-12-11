<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SecondBrain.ai') }}</title>

        <script>
            if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-carbon dark:text-[#F4F3EB] antialiased slipbox-ground">
        <div
            x-data="{ isDark: document.documentElement.classList.contains('dark') }"
            @theme-changed.window="isDark = $event.detail.isDark"
            class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8 relative"
        >
            <button
                @click="window.toggleDarkMode()"
                type="button"
                class="fixed top-4 right-4 p-2 rounded border border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF7] dark:bg-desk-card text-carbon dark:text-[#F4F3EB] hover:border-[#9E9B8E] transition focus:outline-none"
                title="Toggle Light / Dark Mode"
                aria-label="Toggle Light / Dark Mode"
            >
                <svg x-show="isDark" class="w-4 h-4 text-brass-mid" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <svg x-show="!isDark" class="w-4 h-4 text-carbon" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
            </button>

            <div class="mb-2">
                <a href="/" class="inline-flex items-center">
                    <x-application-logo class="text-xl" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-4 px-7 py-6 ruled-card border border-[#9E9B8E] dark:border-desk-rule shadow-[0_12px_28px_rgba(24,24,27,0.08)] overflow-hidden rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
