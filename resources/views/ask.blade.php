<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="font-sans font-bold text-xl text-carbon dark:text-[#F4F3EB] leading-tight flex items-center gap-2.5">
                <svg class="w-5 h-5 text-vermilion dark:text-vermilion-dark shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-4 4v-4z" />
                </svg>
                {{ __('Ask Your Second Brain') }}
            </h2>

            <a href="{{ route('notes.index') }}" class="px-3.5 py-1.5 rounded border border-hairline dark:border-desk-rule bg-rag dark:bg-desk text-xs font-medium text-ink-body dark:text-[#C5C1B4] hover:border-[#9E9B8E] transition">
                &larr; Back to Notes
            </a>
        </div>
    </x-slot>

    @php
        $markdownOptions = [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ];
    @endphp

    <div class="py-10 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Query Slip -->
            <div class="ruled-card rounded-lg border border-[#9E9B8E] dark:border-desk-rule shadow-[0_12px_28px_rgba(24,24,27,0.08)] p-6 sm:p-8">
                <div class="flex items-center justify-between pb-3 mb-5 border-b border-hairline dark:border-desk-rule font-mono text-[11px] uppercase tracking-[0.09em] text-ink-muted dark:text-[#9A9688]">
                    <span>RETRIEVAL &amp; SYNTHESIS // SLIPBOX Q&amp;A</span>
                    <span class="text-vermilion dark:text-vermilion-dark">GROUNDED IN YOUR CARDS</span>
                </div>

                <form action="{{ route('ask.query') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        <div class="md:col-span-3">
                            <label for="question" class="sr-only">Ask a question across your notes</label>
                            <input
                                id="question"
                                type="text"
                                name="question"
                                value="{{ old('question', $question ?? '') }}"
                                required
                                minlength="3"
                                placeholder="Ask anything across your notes... (e.g. What did I note about Redis caching?)"
                                class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] text-sm p-3 focus:border-vermilion focus:ring focus:ring-vermilion/20"
                            />
                        </div>
                        <div>
                            <select name="notebook_id" class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] text-sm p-3 focus:border-vermilion">
                                <option value="">All Notebooks</option>
                                @foreach ($notebooks as $nb)
                                    <option value="{{ $nb->id }}" {{ ($selectedNotebookId ?? '') === (string) $nb->id ? 'selected' : '' }}>
                                        {{ $nb->iconEmoji() }} {{ $nb->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @error('question')
                        <p class="text-xs text-vermilion dark:text-vermilion-dark">{{ $message }}</p>
                    @enderror

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        @if ($suggestedTags->isNotEmpty())
                            <div class="flex flex-wrap items-center gap-1.5 text-xs">
                                <span class="font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-[#9A9688]">Try:</span>
                                @foreach ($suggestedTags as $stag)
                                    <button
                                        type="button"
                                        onclick="document.getElementById('question').value='Summarize my notes on {{ $stag }}'"
                                        class="px-2 py-0.5 rounded font-mono text-[11px] bg-rag-deep dark:bg-desk-elevated border border-[#CBC8BA] dark:border-desk-rule text-ink-body dark:text-[#C5C1B4] hover:border-vermilion hover:text-vermilion transition"
                                    >
                                        #{{ $stag }}
                                    </button>
                                @endforeach
                            </div>
                        @else
                            <span></span>
                        @endif

                        <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-vermilion hover:bg-vermilion-hover dark:bg-vermilion-dark dark:hover:bg-vermilion text-[#FAF7F0] text-sm font-medium transition">
                            Ask Slipbox
                        </button>
                    </div>
                </form>
            </div>

            <!-- Answer Card -->
            @if ($result !== null)
                <div class="bg-[#1C1B18] dark:bg-desk-card rounded-lg p-6 sm:p-8 text-[#F4F3EB] border border-[#35332C] shadow-[0_12px_28px_rgba(24,24,27,0.12)]">
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#35332C] font-mono text-[11px] uppercase tracking-[0.09em]">
                        <span class="text-brass-mid">Synthesis Answer</span>
                        <span class="text-[#9A9688]">
                            Source: {{ $result['source'] === 'openai' ? 'OpenAI Synthesis' : 'Local Card Retrieval' }}
                        </span>
                    </div>

                    <div class="markdown-body !text-[#F4F3EB] max-w-[68ch]">
                        {!! Str::markdown($result['answer'], $markdownOptions) !!}
                    </div>
                </div>

                @if ($sourceNotes->isNotEmpty())
                    <div class="ruled-card rounded-lg border border-[#9E9B8E] dark:border-desk-rule p-6 sm:p-7">
                        <h3 class="font-sans font-bold text-carbon dark:text-[#F4F3EB] text-base mb-4 pb-3 border-b border-hairline dark:border-desk-rule">
                            Cited Source Cards ({{ $sourceNotes->count() }})
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach ($sourceNotes as $card)
                                <a href="{{ route('notes.show', $card) }}" class="p-4 rounded-md border border-hairline dark:border-desk-rule bg-rag dark:bg-desk hover:border-vermilion dark:hover:border-vermilion-dark transition group">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <span class="font-mono text-[11px] text-vermilion dark:text-vermilion-dark tabular-nums">CARD #{{ $card->shortCode() }}</span>
                                        @if ($card->notebook)
                                            <span class="font-mono text-[10.5px] text-ink-muted dark:text-[#9A9688]">{{ $card->notebook->iconEmoji() }} {{ $card->notebook->name }}</span>
                                        @endif
                                    </div>
                                    <h4 class="font-sans font-bold text-sm text-carbon dark:text-[#F4F3EB] group-hover:text-vermilion dark:group-hover:text-vermilion-dark transition">
                                        {{ $card->title ?: 'Untitled Note' }}
                                    </h4>
                                    <p class="font-serif text-xs text-ink-body dark:text-[#C5C1B4] mt-1.5 line-clamp-2 leading-relaxed">
                                        {{ $card->summary ?? Str::limit($card->content, 110) }}
                                    </p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif

        </div>
    </div>
</x-app-layout>
