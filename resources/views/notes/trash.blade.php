<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="font-sans font-bold text-xl text-carbon dark:text-[#F4F3EB] leading-tight flex items-center gap-2.5">
                <svg class="w-5 h-5 text-vermilion dark:text-vermilion-dark shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                {{ __('Trash Drawer') }}
            </h2>

            <div class="flex items-center gap-3">
                @if ($notes->isNotEmpty())
                    <form action="{{ route('notes.trash.empty') }}" method="POST" onsubmit="return confirm('Permanently delete all trashed notes? This cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3.5 py-1.5 rounded border border-[#E5ABA5] dark:border-[#5D241E] bg-[#FBEAE8] dark:bg-[#2C1513] text-[#9E2B1E] dark:text-[#F1948A] hover:bg-[#9E2B1E] hover:text-[#FAF7F0] text-xs font-mono uppercase tracking-wider transition">
                            Empty Trash
                        </button>
                    </form>
                @endif
                <a href="{{ route('notes.index') }}" class="px-3.5 py-1.5 rounded border border-hairline dark:border-desk-rule bg-rag dark:bg-desk text-xs font-medium text-ink-body dark:text-[#C5C1B4] hover:border-[#9E9B8E] transition">
                    &larr; Back to Notes
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 rounded-md bg-[#EBF3EC] dark:bg-[#19281D] border border-[#BBD3C0] dark:border-[#2C4A33] text-[#1E5631] dark:text-[#78C28B] text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            @if ($notes->isEmpty())
                <div class="ruled-card rounded-lg p-12 text-center border border-[#9E9B8E] dark:border-desk-rule max-w-lg mx-auto">
                    <h3 class="font-sans font-bold text-lg text-carbon dark:text-[#F4F3EB]">Trash is empty</h3>
                    <p class="font-serif text-sm text-ink-body dark:text-[#C5C1B4] mt-1.5 mb-6">Deleted notes land here so you can restore them anytime before permanently deleting.</p>
                    <a href="{{ route('notes.index') }}" class="inline-flex items-center px-5 py-2.5 rounded bg-vermilion hover:bg-vermilion-hover text-[#FAF7F0] text-sm font-medium transition">
                        Return to Notes
                    </a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($notes as $note)
                        <div class="ruled-card rounded-lg border border-[#9E9B8E] dark:border-desk-rule p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2 font-mono text-[11px] text-ink-muted dark:text-[#9A9688]">
                                    <span class="text-vermilion dark:text-vermilion-dark">CARD #{{ $note->shortCode() }}</span>
                                    <span>&middot;</span>
                                    <span>Deleted {{ $note->deleted_at?->diffForHumans() }}</span>
                                    @if ($note->notebook)
                                        <span>&middot; {{ $note->notebook->iconEmoji() }} {{ $note->notebook->name }}</span>
                                    @endif
                                </div>
                                <h3 class="font-sans font-bold text-base text-carbon dark:text-[#F4F3EB] mt-1 truncate">
                                    {{ $note->title ?? 'Untitled Note' }}
                                </h3>
                                <p class="font-serif text-xs text-ink-body dark:text-[#C5C1B4] mt-1 line-clamp-2">
                                    {{ $note->summary ?? Str::limit($note->content, 160) }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <form action="{{ route('notes.restore', $note->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3.5 py-1.5 rounded border border-brass-border/40 bg-brass-mid/30 text-carbon dark:text-[#F4F3EB] hover:bg-brass-mid text-xs font-mono uppercase tracking-wider transition">
                                        Restore
                                    </button>
                                </form>

                                <form action="{{ route('notes.force-delete', $note->id) }}" method="POST" onsubmit="return confirm('Permanently delete this note forever?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3.5 py-1.5 rounded border border-[#E5ABA5] dark:border-[#5D241E] bg-[#FBEAE8] dark:bg-[#2C1513] text-[#9E2B1E] dark:text-[#F1948A] hover:bg-[#9E2B1E] hover:text-[#FAF7F0] text-xs font-mono uppercase tracking-wider transition">
                                        Delete Forever
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($notes->hasPages())
                    <div class="mt-6">
                        {{ $notes->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
