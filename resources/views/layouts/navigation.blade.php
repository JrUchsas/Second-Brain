<nav x-data="{ open: false, isDark: document.documentElement.classList.contains('dark') }" @theme-changed.window="isDark = $event.detail.isDark" class="bg-rag/95 dark:bg-desk-card border-b border-[#9E9B8E] dark:border-desk-rule transition-colors duration-200">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('notes.index') }}">
                        <x-application-logo class="block" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-8 sm:flex">
                    <x-nav-link :href="route('notes.index')" :active="request()->routeIs('notes.index') || request()->routeIs('notes.search')">
                        {{ __('Notes') }}
                    </x-nav-link>
                    <x-nav-link :href="route('graph')" :active="request()->routeIs('graph')">
                        <svg class="w-4 h-4 me-1.5 opacity-80" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="6" cy="12" r="2.5"/><circle cx="17" cy="6" r="2.5"/><circle cx="17" cy="18" r="2.5"/>
                            <path stroke-linecap="round" d="M8.2 10.8 14.8 7.2M8.2 13.2l6.6 3.6"/>
                        </svg>
                        {{ __('Graph') }}
                    </x-nav-link>
                    <x-nav-link :href="route('ask.index')" :active="request()->routeIs('ask.*')">
                        <svg class="w-4 h-4 me-1.5 opacity-80" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-4 4v-4z" />
                        </svg>
                        {{ __('Ask Brain') }}
                    </x-nav-link>
                    <x-nav-link :href="route('tags.index')" :active="request()->routeIs('tags.*')">
                        {{ __('Tags') }}
                    </x-nav-link>
                    <x-nav-link :href="route('notes.trash')" :active="request()->routeIs('notes.trash')">
                        {{ __('Trash') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Right Nav Actions: Quick Capture + New Note + Dark Mode Switch + Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 sm:gap-2.5">
                <button
                    type="button"
                    @click="$dispatch('open-quick-capture')"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-hairline dark:border-desk-rule bg-rag-deep dark:bg-desk text-carbon dark:text-[#F4F3EB] hover:border-vermilion dark:hover:border-vermilion-dark font-mono text-[11px] uppercase tracking-wider transition"
                    title="Quick Capture (Press Q)"
                >
                    <span>Quick Slip</span>
                    <kbd class="px-1 py-0.2 rounded bg-rag dark:bg-desk-card border border-hairline dark:border-desk-rule text-[10px]">Q</kbd>
                </button>

                <a href="{{ route('notes.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded bg-vermilion hover:bg-vermilion-hover dark:bg-vermilion-dark dark:hover:bg-vermilion text-[#FAF7F0] font-sans text-xs font-medium tracking-wide transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                    </svg>
                    New Note
                </a>

                <!-- Dark Mode Toggle Button -->
                <button
                    @click="window.toggleDarkMode()"
                    type="button"
                    class="p-2 rounded border border-hairline dark:border-desk-rule bg-rag-deep dark:bg-desk text-ink-body dark:text-[#C5C1B4] hover:border-[#9E9B8E] dark:hover:border-[#555246] transition focus:outline-none"
                    title="Toggle Dark / Light Mode"
                    aria-label="Toggle Dark / Light Mode"
                >
                    <svg x-show="isDark" class="w-4 h-4 text-brass-mid" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg x-show="!isDark" class="w-4 h-4 text-carbon" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-1.5 border border-hairline dark:border-desk-rule text-sm leading-4 font-medium rounded text-carbon dark:text-[#F4F3EB] bg-rag-deep dark:bg-desk hover:border-[#9E9B8E] dark:hover:border-[#555246] focus:outline-none transition duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1.5">
                                <svg class="fill-current h-4 w-4 text-ink-muted" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden gap-2">
                <button
                    @click="$dispatch('open-quick-capture')"
                    type="button"
                    class="px-2.5 py-1.5 rounded bg-vermilion text-[#FAF7F0] text-xs font-medium"
                >
                    + Slip
                </button>

                <button
                    @click="window.toggleDarkMode()"
                    type="button"
                    class="p-2 rounded border border-hairline dark:border-desk-rule text-ink-body dark:text-[#C5C1B4] hover:bg-rag-deep dark:hover:bg-desk"
                    aria-label="Toggle Dark / Light Mode"
                >
                    <svg x-show="isDark" class="w-4 h-4 text-brass-mid" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg x-show="!isDark" class="w-4 h-4 text-carbon" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded text-ink-body dark:text-[#C5C1B4] hover:text-carbon dark:hover:text-[#F4F3EB] hover:bg-rag-deep dark:hover:bg-desk focus:outline-none transition duration-150 ease-in-out" aria-label="Toggle Navigation Menu">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-rag dark:bg-desk-card border-b border-[#9E9B8E] dark:border-desk-rule">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('notes.index')" :active="request()->routeIs('notes.index')">
                {{ __('Notes') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('graph')" :active="request()->routeIs('graph')">
                {{ __('Knowledge Graph') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('ask.index')" :active="request()->routeIs('ask.*')">
                {{ __('Ask Brain') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('tags.index')" :active="request()->routeIs('tags.*')">
                {{ __('Tags') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('notes.trash')" :active="request()->routeIs('notes.trash')">
                {{ __('Trash') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('notes.create')" :active="request()->routeIs('notes.create')">
                {{ __('New Note') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-hairline dark:border-desk-rule">
            <div class="px-4">
                <div class="font-medium text-base text-carbon dark:text-[#F4F3EB]">{{ Auth::user()->name }}</div>
                <div class="font-mono text-xs text-ink-muted dark:text-[#9A9688]">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
