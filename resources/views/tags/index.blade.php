<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="font-sans font-bold text-xl text-carbon dark:text-[#F4F3EB] leading-tight flex items-center gap-2.5">
                <span class="font-mono text-vermilion dark:text-vermilion-dark">#</span>
                {{ __('Tag Directory') }}
            </h2>

            <a href="{{ route('notes.index') }}" class="px-3.5 py-1.5 rounded border border-hairline dark:border-desk-rule bg-rag dark:bg-desk text-xs font-medium text-ink-body dark:text-[#C5C1B4] hover:border-[#9E9B8E] transition">
                &larr; Back to Notes
            </a>
        </div>
    </x-slot>

    <div class="py-10 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 rounded-md bg-[#EBF3EC] dark:bg-[#19281D] border border-[#BBD3C0] dark:border-[#2C4A33] text-[#1E5631] dark:text-[#78C28B] text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->has('name'))
                <div class="p-4 rounded-md bg-[#FBEAE8] dark:bg-[#311714] border border-[#E5ABA5] dark:border-[#6B2820] text-vermilion dark:text-vermilion-dark text-sm">
                    {{ $errors->first('name') }}
                </div>
            @endif

            @if ($tags->isEmpty())
                <div class="ruled-card rounded-lg p-12 text-center border border-[#9E9B8E] dark:border-desk-rule max-w-lg mx-auto">
                    <h3 class="font-sans font-bold text-lg text-carbon dark:text-[#F4F3EB]">No tags indexed yet</h3>
                    <p class="font-serif text-sm text-ink-body dark:text-[#C5C1B4] mt-1.5 mb-6">Capture a note or edit tags on an existing card to build your tag index.</p>
                    <a href="{{ route('notes.create') }}" class="inline-flex items-center px-5 py-2.5 rounded bg-vermilion hover:bg-vermilion-hover text-[#FAF7F0] text-sm font-medium transition">
                        Capture First Note
                    </a>
                </div>
            @else
                <div class="ruled-card rounded-lg border border-[#9E9B8E] dark:border-desk-rule overflow-hidden">
                    <div class="px-6 py-4 border-b border-hairline dark:border-desk-rule bg-rag-deep dark:bg-desk-elevated flex items-center justify-between">
                        <span class="font-mono text-xs uppercase tracking-wider text-ink-muted dark:text-[#9A9688]">{{ $tags->count() }} Active Tag(s)</span>
                        <span class="font-mono text-[11px] text-ink-muted dark:text-[#9A9688]">Renaming to an existing tag merges them across your cards</span>
                    </div>

                    <div class="divide-y divide-hairline dark:divide-desk-rule">
                        @foreach ($tags as $tag)
                            <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <a href="{{ route('notes.index', ['tag' => $tag['name']]) }}" class="px-2.5 py-1 rounded text-xs font-mono bg-rag-deep dark:bg-desk-elevated text-carbon dark:text-[#F4F3EB] border border-[#CBC8BA] dark:border-desk-rule hover:border-vermilion hover:text-vermilion transition">
                                        #{{ $tag['name'] }}
                                    </a>
                                    <span class="font-mono text-xs text-ink-muted dark:text-[#9A9688] tabular-nums">
                                        {{ $tag['count'] }} {{ Str::plural('card', $tag['count']) }}
                                    </span>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    <form action="{{ route('tags.update', $tag['id']) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input
                                            type="text"
                                            name="name"
                                            value="{{ $tag['name'] }}"
                                            required
                                            maxlength="50"
                                            class="w-40 text-xs font-mono rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] py-1.5 px-2.5 focus:border-vermilion"
                                        />
                                        <button type="submit" class="px-3 py-1.5 rounded border border-hairline dark:border-desk-rule bg-rag dark:bg-desk text-xs font-medium text-carbon dark:text-[#F4F3EB] hover:border-vermilion transition">
                                            Rename / Merge
                                        </button>
                                    </form>

                                    <form action="{{ route('tags.destroy', $tag['id']) }}" method="POST" onsubmit="return confirm('Remove #{{ $tag['name'] }} from all your notes?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded border border-[#E5ABA5] dark:border-[#5D241E] bg-[#FBEAE8] dark:bg-[#2C1513] text-[#9E2B1E] dark:text-[#F1948A] hover:bg-[#9E2B1E] hover:text-[#FAF7F0] text-xs font-medium transition">
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
