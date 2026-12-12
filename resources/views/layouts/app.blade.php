<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SecondBrain.ai') }}</title>

        <!-- Script to prevent Dark Mode FOUC (Flash of Unstyled Content) -->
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
    <body
        x-data="{
            quickCaptureOpen: false,
            quickTitle: '',
            quickContent: '',
            quickNotebookId: '',
            quickSubmitting: false,
            quickError: null,
            quickSavedUrl: null,
            openQuickCapture() {
                this.quickCaptureOpen = true;
                this.quickError = null;
                this.quickSavedUrl = null;
                this.$nextTick(() => document.getElementById('quick-capture-content')?.focus());
            },
            submitQuickCapture() {
                if (!this.quickContent || this.quickContent.trim().length < 3) {
                    this.quickError = 'Please enter at least 3 characters.';
                    return;
                }
                this.quickSubmitting = true;
                this.quickError = null;
                fetch('{{ route('notes.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
                    },
                    body: JSON.stringify({
                        title: this.quickTitle || null,
                        content: this.quickContent,
                        notebook_id: this.quickNotebookId || null,
                    }),
                })
                .then(async (res) => {
                    const data = await res.json();
                    if (!res.ok) {
                        throw new Error(data.message || 'Unable to save note.');
                    }
                    this.quickSubmitting = false;
                    this.quickTitle = '';
                    this.quickContent = '';
                    this.quickSavedUrl = data.url;
                    if (window.location.pathname === '/notes') {
                        window.location.reload();
                    }
                })
                .catch((err) => {
                    this.quickSubmitting = false;
                    this.quickError = err.message || 'Unable to save note.';
                });
            },
            handleGlobalQuickKey(e) {
                if (e.key === 'Escape' && this.quickCaptureOpen) {
                    this.quickCaptureOpen = false;
                    return;
                }
                const tag = document.activeElement?.tagName;
                const isTyping = ['INPUT', 'TEXTAREA', 'SELECT'].includes(tag) || document.activeElement?.isContentEditable;
                if (!isTyping && !e.metaKey && !e.ctrlKey && !e.altKey && e.key.toLowerCase() === 'q') {
                    e.preventDefault();
                    this.openQuickCapture();
                }
            }
        }"
        @open-quick-capture.window="openQuickCapture()"
        @keydown.window="handleGlobalQuickKey($event)"
        class="font-sans antialiased slipbox-ground text-carbon dark:text-[#F4F3EB] transition-colors duration-200"
    >
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-rag/95 dark:bg-desk-card/95 border-b border-hairline dark:border-desk-rule transition-colors duration-200">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        @auth
            <!-- Global Quick Capture Modal -->
            <div x-show="quickCaptureOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-carbon/60">
                <div @click.away="quickCaptureOpen = false" class="ruled-card rounded-lg shadow-[0_18px_40px_rgba(24,24,27,0.24)] max-w-xl w-full p-6 border border-[#9E9B8E] dark:border-desk-rule">
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-hairline dark:border-desk-rule">
                        <div>
                            <span class="font-mono text-[11px] uppercase tracking-[0.09em] text-vermilion dark:text-vermilion-dark">QUICK SLIP CAPTURE</span>
                            <h3 class="font-sans font-bold text-lg text-carbon dark:text-[#F4F3EB]">Jot a Thought Without Leaving This Page</h3>
                        </div>
                        <button type="button" @click="quickCaptureOpen = false" class="text-ink-muted hover:text-carbon dark:hover:text-[#F4F3EB] text-lg leading-none px-1.5">&times;</button>
                    </div>

                    <div x-show="quickSavedUrl" x-cloak class="mb-4 p-3 rounded bg-[#EBF3EC] dark:bg-[#19281D] border border-[#BBD3C0] dark:border-[#2C4A33] text-xs font-medium text-[#1E5631] dark:text-[#78C28B] flex items-center justify-between">
                        <span>Slip saved and queued for AI analysis.</span>
                        <a :href="quickSavedUrl" class="font-mono underline">Open Card &rarr;</a>
                    </div>

                    <div x-show="quickError" x-cloak class="mb-4 p-3 rounded bg-[#FBEAE8] dark:bg-[#311714] border border-[#E5ABA5] dark:border-[#6B2820] text-xs text-vermilion dark:text-vermilion-dark" x-text="quickError"></div>

                    <form @submit.prevent="submitQuickCapture()" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-mono text-[11px] uppercase tracking-[0.08em] text-ink-body dark:text-[#C5C1B4] mb-1">Optional Title</label>
                                <input
                                    type="text"
                                    x-model="quickTitle"
                                    placeholder="Leave blank for AI title"
                                    class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] text-sm focus:border-vermilion focus:ring focus:ring-vermilion/20"
                                />
                            </div>
                            <div>
                                <label class="block font-mono text-[11px] uppercase tracking-[0.08em] text-ink-body dark:text-[#C5C1B4] mb-1">Notebook</label>
                                <select x-model="quickNotebookId" class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] text-sm focus:border-vermilion">
                                    <option value="">None (General)</option>
                                    @foreach (auth()->user()->notebooks()->get() as $quickNb)
                                        <option value="{{ $quickNb->id }}">{{ $quickNb->iconEmoji() }} {{ $quickNb->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="quick-capture-content" class="block font-mono text-[11px] uppercase tracking-[0.08em] text-ink-body dark:text-[#C5C1B4] mb-1">Raw Note (Markdown &amp; [[Wiki-Links]])</label>
                            <textarea
                                id="quick-capture-content"
                                x-model="quickContent"
                                rows="6"
                                placeholder="Paste a snippet, link [[Existing Card]], or jot a quick idea..."
                                class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] font-mono text-sm leading-relaxed focus:border-vermilion focus:ring focus:ring-vermilion/20"
                            ></textarea>
                        </div>

                        <div class="flex items-center justify-between pt-3 border-t border-hairline dark:border-desk-rule">
                            <span class="font-mono text-[11px] text-ink-muted dark:text-[#9A9688]">Press Q anywhere to open &middot; Esc to close</span>
                            <div class="flex gap-2">
                                <button type="button" @click="quickCaptureOpen = false" class="px-4 py-2 rounded text-sm font-medium border border-hairline dark:border-desk-rule text-ink-body dark:text-[#C5C1B4] hover:bg-rag-deep dark:hover:bg-desk-elevated">
                                    Close
                                </button>
                                <button type="submit" :disabled="quickSubmitting" class="px-5 py-2 rounded bg-vermilion hover:bg-vermilion-hover dark:bg-vermilion-dark dark:hover:bg-vermilion text-[#FAF7F0] text-sm font-medium transition disabled:opacity-60">
                                    <span x-text="quickSubmitting ? 'Saving...' : 'Save & Analyze'"></span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endauth
    </body>
</html>
