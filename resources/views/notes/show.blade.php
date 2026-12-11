<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('notes.index') }}" class="p-2 rounded border border-hairline dark:border-desk-rule text-ink-body dark:text-[#C5C1B4] hover:border-[#9E9B8E] hover:bg-rag-deep dark:hover:bg-desk transition" aria-label="Back to Notes">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="font-mono text-xs font-medium tracking-wider text-vermilion dark:text-vermilion-dark tabular-nums">CARD #{{ str_pad((string) $note->id, 3, '0', STR_PAD_LEFT) }}</span>
                        <h2 class="font-sans font-bold text-xl text-carbon dark:text-[#F4F3EB] leading-tight">
                            {{ $note->title ?? 'Untitled Note' }}
                        </h2>
                    </div>

                    <!-- Move Note to Notebook Dropdown -->
                    <form action="{{ route('notes.notebook', $note) }}" method="POST" class="inline-flex items-center gap-2 mt-1.5">
                        @csrf
                        @method('PATCH')
                        <span class="font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-[#9A9688]">Box:</span>
                        <select
                            name="notebook_id"
                            onchange="this.form.submit()"
                            class="text-xs rounded border-hairline dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] py-1 pl-2.5 pr-7 font-medium focus:ring-vermilion focus:border-vermilion cursor-pointer"
                        >
                            <option value="">None (General)</option>
                            @foreach ($notebooks as $nb)
                                <option value="{{ $nb->id }}" {{ $note->notebook_id === $nb->id ? 'selected' : '' }}>
                                    {{ $nb->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if ($note->status === 'completed')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-[11px] font-mono uppercase tracking-wider bg-[#EBF3EC] dark:bg-[#19281D] text-[#1E5631] dark:text-[#78C28B] border border-[#BBD3C0] dark:border-[#2C4A33]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#1E5631] dark:bg-[#78C28B]"></span>
                        AI Completed
                    </span>
                @elseif ($note->status === 'processing')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-[11px] font-mono uppercase tracking-wider bg-[#FCF2E2] dark:bg-[#2B2113] text-[#853E0D] dark:text-brass-mid border border-brass-mid">
                        <svg class="w-3.5 h-3.5 animate-spin text-brass dark:text-brass-mid" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Processing...
                    </span>
                @elseif ($note->status === 'failed')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-[11px] font-mono uppercase tracking-wider bg-[#FBEAE8] dark:bg-[#311714] text-vermilion dark:text-vermilion-dark border border-[#E5ABA5] dark:border-[#6B2820]">
                        <span class="w-1.5 h-1.5 rounded-full bg-vermilion dark:bg-vermilion-dark"></span>
                        AI Processing Failed
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-[11px] font-mono uppercase tracking-wider bg-rag-deep dark:bg-desk-elevated text-ink-body dark:text-brass-mid border border-hairline dark:border-desk-rule">
                        Queued for AI
                    </span>
                @endif

                <form action="{{ route('notes.pin', $note) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border {{ $note->is_pinned ? 'border-brass-border bg-brass-mid/30 text-carbon dark:text-[#F4F3EB]' : 'border-hairline dark:border-desk-rule bg-rag dark:bg-desk text-ink-body dark:text-[#C5C1B4] hover:border-[#9E9B8E]' }} font-medium text-xs transition">
                        {{ $note->is_pinned ? 'Pinned' : 'Pin' }}
                    </button>
                </form>

                <form action="{{ route('notes.reanalyze', $note) }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-vermilion/40 dark:border-vermilion-dark/50 bg-[#FBF2F0] dark:bg-[#2A1916] text-vermilion dark:text-vermilion-dark hover:bg-vermilion hover:text-[#FAF7F0] dark:hover:bg-vermilion-dark dark:hover:text-[#FAF7F0] font-medium text-xs transition">
                        {{ $note->status === 'failed' ? 'Retry AI Analysis' : 'Re-analyze' }}
                    </button>
                </form>

                <a href="{{ route('notes.edit', $note) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-hairline dark:border-desk-rule bg-rag dark:bg-desk text-carbon dark:text-[#F4F3EB] hover:border-[#9E9B8E] font-medium text-xs transition">
                    Edit
                </a>

                <a href="{{ route('notes.export', $note) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-hairline dark:border-desk-rule bg-rag dark:bg-desk text-carbon dark:text-[#F4F3EB] hover:border-[#9E9B8E] font-medium text-xs transition">
                    Export .md
                </a>

                <form action="{{ route('notes.destroy', $note) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this note?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-[#E5ABA5] dark:border-[#5D241E] bg-[#FBEAE8] dark:bg-[#2C1513] text-[#9E2B1E] dark:text-[#F1948A] hover:bg-[#9E2B1E] hover:text-[#FAF7F0] font-medium text-xs transition">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    @php
        $markdownOptions = [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ];
        $normalizedIdeas = $note->ai_ideas
            ? preg_replace('/^•\s+/m', '- ', $note->ai_ideas)
            : null;
    @endphp

    <div
        x-data="{
            status: '{{ $note->status }}',
            pollTimer: null,
            attempts: 0,
            init() {
                if (this.status === 'pending' || this.status === 'processing') {
                    this.pollTimer = setInterval(async () => {
                        if (this.attempts >= 60) {
                            clearInterval(this.pollTimer);
                            return;
                        }
                        this.attempts++;
                        try {
                            const res = await fetch('{{ route('notes.status', $note) }}');
                            if (!res.ok) throw new Error('HTTP ' + res.status);
                            const data = await res.json();
                            if (data.status === 'completed' || data.status === 'failed') {
                                clearInterval(this.pollTimer);
                                window.location.reload();
                            }
                        } catch (e) {
                            if (this.attempts >= 5) clearInterval(this.pollTimer);
                        }
                    }, 1500);
                }
            },
            destroy() {
                if (this.pollTimer) clearInterval(this.pollTimer);
            }
        }"
        class="py-10 min-h-screen transition-colors duration-200"
    >
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="p-4 rounded-md bg-[#EBF3EC] dark:bg-[#19281D] border border-[#BBD3C0] dark:border-[#2C4A33] text-[#1E5631] dark:text-[#78C28B] text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <!-- AI Summary Callout Box -->
            @if ($note->summary)
                <div class="bg-[#1C1B18] dark:bg-desk-card rounded-lg p-6 text-[#F4F3EB] border border-[#35332C] shadow-[0_10px_24px_rgba(24,24,27,0.1)]">
                    <div class="flex items-center justify-between pb-2.5 mb-3 border-b border-[#35332C] font-mono text-[11px] uppercase tracking-[0.09em] text-brass-mid">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            AI Executive Summary
                        </span>
                        <span class="text-[#9A9688] tabular-nums">CARD #{{ str_pad((string) $note->id, 3, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <p class="font-serif text-[#F4F3EB] leading-relaxed text-[16px]">
                        {{ $note->summary }}
                    </p>
                </div>
            @endif

            <!-- Main Note Body -->
            <div class="ruled-card rounded-lg border border-[#9E9B8E] dark:border-desk-rule shadow-[0_12px_28px_rgba(24,24,27,0.08)] p-6 sm:p-9">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 mb-5 border-b border-hairline dark:border-desk-rule font-mono text-[11px] uppercase tracking-[0.08em] text-ink-muted dark:text-[#9A9688]">
                    <span>Created {{ $note->created_at->format('M j, Y · g:i A') }}</span>
                    <span class="tabular-nums">{{ Str::wordCount($note->content) }} words</span>
                </div>

                <!-- Clickable Tags Row -->
                @if ($note->tags->isNotEmpty())
                    <div class="flex flex-wrap gap-2 mb-6 pb-4 border-b border-hairline dark:border-desk-rule">
                        @foreach ($note->tags as $tag)
                            <a href="{{ route('notes.index', ['tag' => $tag->name]) }}" class="inline-flex items-center px-2.5 py-1 rounded text-xs font-mono bg-rag-deep dark:bg-desk-elevated text-ink-body dark:text-[#C5C1B4] border border-[#CBC8BA] dark:border-desk-rule hover:border-vermilion hover:text-vermilion dark:hover:border-vermilion-dark dark:hover:text-vermilion-dark transition">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <!-- Full Content (Rendered Markdown) -->
                <div class="markdown-body max-w-[68ch]">
                    {!! Str::markdown($note->content, $markdownOptions) !!}
                </div>
            </div>

            <!-- AI Generated Ideas & Key Takeaways -->
            @if ($normalizedIdeas)
                <div class="bg-rag-deep dark:bg-desk-card rounded-lg border border-[#9E9B8E] dark:border-desk-rule p-6 sm:p-8">
                    <h4 class="font-sans font-bold text-carbon dark:text-[#F4F3EB] text-base mb-4 pb-3 border-b border-hairline dark:border-desk-rule flex items-center gap-2">
                        <svg class="w-4 h-4 text-brass dark:text-brass-mid shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                        AI Generated Ideas &amp; Key Takeaways
                    </h4>
                    <div class="markdown-body max-w-[68ch]">
                        {!! Str::markdown($normalizedIdeas, $markdownOptions) !!}
                    </div>
                </div>
            @endif

            <!-- Related / Linked Notes -->
            @if ($note->linkedNotes->isNotEmpty())
                <div class="ruled-card rounded-lg border border-[#9E9B8E] dark:border-desk-rule p-6 sm:p-7">
                    <h4 class="font-sans font-bold text-carbon dark:text-[#F4F3EB] text-base mb-4 pb-3 border-b border-hairline dark:border-desk-rule flex items-center gap-2">
                        <svg class="w-4 h-4 text-vermilion dark:text-vermilion-dark shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                        </svg>
                        Related Notes (Auto-Linked)
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($note->linkedNotes as $related)
                            <a href="{{ route('notes.show', $related) }}" class="p-4 rounded-md border border-hairline dark:border-desk-rule bg-rag dark:bg-desk hover:border-vermilion dark:hover:border-vermilion-dark transition group">
                                <div class="font-mono text-[11px] text-vermilion dark:text-vermilion-dark tabular-nums mb-1">CARD #{{ str_pad((string) $related->id, 3, '0', STR_PAD_LEFT) }}</div>
                                <h5 class="font-sans font-bold text-carbon dark:text-[#F4F3EB] text-sm group-hover:text-vermilion dark:group-hover:text-vermilion-dark transition">
                                    {{ $related->title ?? 'Untitled Note' }}
                                </h5>
                                <p class="font-serif text-xs text-ink-body dark:text-[#C5C1B4] mt-1.5 line-clamp-2 leading-relaxed">
                                    {{ $related->summary ?? Str::limit($related->content, 80) }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
