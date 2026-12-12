<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-sans font-bold text-xl text-carbon dark:text-[#F4F3EB] leading-tight flex items-center gap-2.5">
                <svg class="w-5 h-5 text-vermilion dark:text-vermilion-dark shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                {{ __('Capture Raw Thought') }}
            </h2>
            <a href="{{ route('notes.index') }}" class="font-mono text-xs uppercase tracking-wider text-ink-muted dark:text-[#9A9688] hover:text-vermilion dark:hover:text-vermilion-dark transition flex items-center gap-1.5">
                &larr; Back to Notes
            </a>
        </div>
    </x-slot>

    <div class="py-10 min-h-screen transition-colors duration-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="ruled-card rounded-lg border border-[#9E9B8E] dark:border-desk-rule shadow-[0_12px_28px_rgba(24,24,27,0.08)] p-6 sm:p-8 transition-all">
                <div class="flex items-center justify-between pb-3 mb-6 border-b border-hairline dark:border-desk-rule font-mono text-[11px] tracking-[0.09em] uppercase text-ink-muted dark:text-[#9A9688]">
                    <span>RAW NOTE // MARKDOWN &amp; WIKI-LINKS</span>
                    <span class="text-vermilion dark:text-vermilion-dark font-medium">NEW INDEX CARD</span>
                </div>

                <div class="mb-6 p-4 rounded-md bg-rag-deep dark:bg-desk-elevated border border-hairline dark:border-desk-rule flex items-start gap-3">
                    <div class="p-1.5 bg-brass dark:bg-brass-mid rounded text-[#FAF7F0] dark:text-carbon shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-sans font-bold text-carbon dark:text-[#F4F3EB] text-sm">AI Instant Processing</h4>
                        <p class="font-serif text-xs text-ink-body dark:text-[#C5C1B4] mt-1 leading-relaxed">Dump raw ideas, meeting notes, articles, or Markdown text below. Background workers distill a title, summary, actionable tasks, normalized tags, and bidirectional links.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('notes.store') }}" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="title" class="block font-mono text-xs uppercase tracking-[0.08em] font-medium text-ink-body dark:text-[#C5C1B4] mb-2">
                                Title (Optional)
                            </label>
                            <input
                                id="title"
                                type="text"
                                name="title"
                                value="{{ old('title', $prefillTitle ?? '') }}"
                                placeholder="Leave blank for AI auto-title"
                                class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] text-sm focus:border-vermilion focus:ring focus:ring-vermilion/20 p-2.5"
                            />
                            @error('title')
                                <p class="mt-2 text-sm text-vermilion dark:text-vermilion-dark font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="notebook_id" class="block font-mono text-xs uppercase tracking-[0.08em] font-medium text-ink-body dark:text-[#C5C1B4] mb-2">
                                Notebook / Box (Optional)
                            </label>
                            <select
                                id="notebook_id"
                                name="notebook_id"
                                class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] text-sm focus:border-vermilion focus:ring focus:ring-vermilion/20 p-2.5"
                            >
                                <option value="">None (General)</option>
                                @foreach ($notebooks as $nb)
                                    <option value="{{ $nb->id }}" {{ old('notebook_id') == $nb->id ? 'selected' : '' }}>
                                        {{ $nb->iconEmoji() }} {{ $nb->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('notebook_id')
                                <p class="mt-2 text-sm text-vermilion dark:text-vermilion-dark font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="content" class="block font-mono text-xs uppercase tracking-[0.08em] font-medium text-ink-body dark:text-[#C5C1B4] mb-2">
                            Raw Note Content (Markdown supported)
                        </label>
                        @include('notes.partials.markdown-editor', [
                            'name' => 'content',
                            'initialContent' => old('content', ''),
                            'draftKey' => 'sb_draft_new',
                            'rows' => 11,
                            'wikiCandidates' => $wikiCandidates ?? [],
                            'autofocus' => true,
                        ])

                        @error('content')
                            <p class="mt-2 text-sm text-vermilion dark:text-vermilion-dark font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-hairline dark:border-desk-rule">
                        <a href="{{ route('notes.index') }}" class="px-4 py-2 rounded border border-[#9E9B8E] dark:border-desk-rule bg-rag dark:bg-desk-card text-ink-body dark:text-[#C5C1B4] hover:bg-rag-deep dark:hover:bg-desk-elevated text-sm font-medium transition">
                            Cancel
                        </a>
                        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded bg-vermilion hover:bg-vermilion-hover dark:bg-vermilion-dark dark:hover:bg-vermilion text-[#FAF7F0] font-sans font-medium text-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                            Process with AI
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
