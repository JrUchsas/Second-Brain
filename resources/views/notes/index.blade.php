<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <h2 class="font-sans font-bold text-xl text-carbon dark:text-[#F4F3EB] leading-tight flex items-center gap-2.5">
                <svg class="w-5 h-5 text-vermilion dark:text-vermilion-dark shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                {{ __('Second Brain Notes') }}
            </h2>

            <div class="flex items-center gap-3 w-full sm:w-auto">
                <form action="{{ route('notes.search') }}" method="GET" class="relative flex-1 sm:w-72">
                    <input
                        id="note-search-input"
                        type="text"
                        name="q"
                        value="{{ $searchQuery ?? '' }}"
                        placeholder="Search notes or tags... (Press /)"
                        class="w-full pl-9 pr-4 py-2 text-sm rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] placeholder:text-ink-muted dark:placeholder:text-[#9A9688] focus:border-vermilion focus:ring focus:ring-vermilion/20"
                    />
                    <svg class="w-4 h-4 text-ink-muted dark:text-[#9A9688] absolute left-3 top-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </form>

                <a href="{{ route('notes.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-vermilion hover:bg-vermilion-hover dark:bg-vermilion-dark dark:hover:bg-vermilion text-[#FAF7F0] font-sans font-medium text-sm transition shrink-0" title="New Note (Press N)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    New Note
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $notebookColors = \App\Models\Notebook::COLORS;
        $notebookIcons = \App\Models\Notebook::ICONS;
    @endphp

    <div
        x-data="{
            showNewNotebookModal: {{ $errors->has('name') || $errors->has('color') || $errors->has('icon') ? 'true' : 'false' }},
            showEditNotebookModal: false,
            editNotebook: { id: null, name: '', color: 'indigo', icon: 'folder' },
            openEditModal(nb) {
                this.editNotebook = { ...nb };
                this.showEditNotebookModal = true;
            },
            handleShortcut(e) {
                if (this.showNewNotebookModal || this.showEditNotebookModal) {
                    if (e.key === 'Escape') {
                        this.showNewNotebookModal = false;
                        this.showEditNotebookModal = false;
                    }
                    return;
                }
                const tag = document.activeElement?.tagName;
                const isTyping = ['INPUT', 'TEXTAREA', 'SELECT'].includes(tag) || document.activeElement?.isContentEditable;
                if ((e.key === '/' && !isTyping) || ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k')) {
                    e.preventDefault();
                    document.getElementById('note-search-input')?.focus();
                } else if (e.key.toLowerCase() === 'n' && !isTyping && !e.metaKey && !e.ctrlKey && !e.altKey) {
                    window.location.href = '{{ route('notes.create') }}';
                }
            }
        }"
        @keydown.window="handleShortcut($event)"
        class="py-10 min-h-screen transition-colors duration-200"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="mb-6 p-4 rounded-md bg-[#EBF3EC] dark:bg-[#19281D] border border-[#BBD3C0] dark:border-[#2C4A33] text-[#1E5631] dark:text-[#78C28B] text-sm font-medium flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>
                </div>
            @endif

            <!-- Brass Slipbox Divider Tabs & Add Notebook -->
            <div class="mb-8 flex items-center justify-between gap-4 overflow-x-auto pb-0 border-b-2 border-brass dark:border-brass-mid">
                <div class="flex items-end gap-1.5 shrink-0">
                    <a
                        href="{{ route('notes.index') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-t-md text-xs font-sans font-semibold transition border border-b-0 {{ is_null($activeNotebookId) && empty($activeTag) && empty($searchQuery) ? 'bg-brass-mid border-brass-border text-carbon' : 'bg-rag dark:bg-desk-card text-ink-body dark:text-[#C5C1B4] border-hairline dark:border-desk-rule hover:bg-rag-deep dark:hover:bg-desk-elevated' }}"
                    >
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h10" />
                        </svg>
                        <span>All Notes</span>
                    </a>

                    @foreach ($notebooks as $nb)
                        <div class="relative group flex items-center">
                            <a
                                href="{{ route('notes.index', ['notebook' => $nb->id]) }}"
                                class="px-4 py-2 rounded-t-md text-xs font-sans font-semibold transition border border-b-0 flex items-center gap-1.5 {{ $activeNotebookId === $nb->id ? 'bg-brass-mid border-brass-border text-carbon pr-8' : 'bg-rag dark:bg-desk-card text-ink-body dark:text-[#C5C1B4] border-hairline dark:border-desk-rule hover:bg-rag-deep dark:hover:bg-desk-elevated group-hover:pr-8' }}"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0 opacity-75" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
                                </svg>
                                <span>{{ $nb->name }}</span>
                                <span class="font-mono text-[11px] opacity-75 tabular-nums">({{ $nb->notes_count }})</span>
                            </a>
                            <button
                                type="button"
                                data-notebook="{{ json_encode(['id' => $nb->id, 'name' => $nb->name, 'color' => $nb->color, 'icon' => $nb->icon]) }}"
                                @click.stop="openEditModal(JSON.parse($el.dataset.notebook))"
                                class="absolute right-2 opacity-0 group-hover:opacity-100 focus:opacity-100 {{ $activeNotebookId === $nb->id ? 'opacity-90 text-carbon hover:text-vermilion' : 'text-ink-muted hover:text-vermilion dark:hover:text-vermilion-dark' }} transition p-0.5 rounded"
                                title="Edit or Delete Notebook"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </button>
                        </div>
                    @endforeach
                </div>

                <button
                    @click="showNewNotebookModal = true"
                    type="button"
                    class="mb-1.5 px-3 py-1.5 rounded text-xs font-mono uppercase tracking-wider bg-rag dark:bg-desk-card text-carbon dark:text-[#F4F3EB] border border-[#9E9B8E] dark:border-desk-rule hover:border-vermilion hover:text-vermilion dark:hover:border-vermilion-dark dark:hover:text-vermilion-dark transition flex items-center gap-1 shrink-0"
                >
                    + New Notebook
                </button>
            </div>

            @if (! empty($searchQuery))
                <div class="mb-6 flex items-center justify-between bg-rag dark:bg-desk-card p-4 rounded-md border border-[#9E9B8E] dark:border-desk-rule">
                    <p class="text-sm text-carbon dark:text-[#F4F3EB] font-medium">
                        Search results for <span class="font-mono font-semibold text-vermilion dark:text-vermilion-dark">"{{ $searchQuery }}"</span>
                        <span class="font-mono text-xs text-ink-muted dark:text-[#9A9688] ml-1.5 tabular-nums">({{ $notes->total() }} matches)</span>
                    </p>
                    <a href="{{ route('notes.index') }}" class="font-mono text-xs uppercase tracking-wider text-vermilion dark:text-vermilion-dark hover:underline">Clear Search</a>
                </div>
            @elseif (! empty($activeTag))
                <div class="mb-6 flex items-center justify-between bg-rag dark:bg-desk-card p-4 rounded-md border border-brass-border/40 dark:border-brass-mid/40">
                    <p class="text-sm text-carbon dark:text-[#F4F3EB] font-medium">
                        Filtered by tag <span class="font-mono font-semibold text-brass-border dark:text-brass-mid">#{{ $activeTag }}</span>
                        <span class="font-mono text-xs text-ink-muted dark:text-[#9A9688] ml-1.5 tabular-nums">({{ $notes->total() }} notes)</span>
                    </p>
                    <a href="{{ route('notes.index') }}" class="font-mono text-xs uppercase tracking-wider text-vermilion dark:text-vermilion-dark hover:underline">Clear Filter</a>
                </div>
            @endif

            @if ($notes->isEmpty())
                <div class="ruled-card rounded-lg p-12 text-center border border-[#9E9B8E] dark:border-desk-rule max-w-lg mx-auto shadow-[0_12px_28px_rgba(24,24,27,0.08)]">
                    <div class="w-12 h-12 rounded-md border border-hairline dark:border-desk-rule bg-rag-deep dark:bg-desk-elevated flex items-center justify-center mx-auto mb-4 text-vermilion dark:text-vermilion-dark">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="font-sans font-bold text-carbon dark:text-[#F4F3EB] text-lg">No notes found</h3>
                    <p class="font-serif text-sm text-ink-body dark:text-[#C5C1B4] mt-1.5 mb-6 leading-relaxed">
                        @if (! empty($searchQuery) || ! empty($activeTag) || ! is_null($activeNotebookId))
                            No cards match this drawer filter. Clear the filter or capture a new slip.
                        @else
                            Start building your Second Brain by indexing your first card.
                        @endif
                    </p>
                    <a href="{{ route('notes.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-vermilion hover:bg-vermilion-hover dark:bg-vermilion-dark dark:hover:bg-vermilion text-[#FAF7F0] font-sans font-medium text-sm transition">
                        Create New Note
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($notes as $note)
                        <div
                            x-data="{
                                id: {{ $note->id }},
                                status: '{{ $note->status }}',
                                title: @js($note->title ?? 'Untitled Note'),
                                summary: @js($note->summary ?? Str::limit($note->content, 140)),
                                tags: @js($note->tags->pluck('name')->all()),
                                pollTimer: null,
                                attempts: 0,
                                checkStatus() {
                                    if (this.status === 'completed' || this.status === 'failed' || this.attempts >= 60) {
                                        clearInterval(this.pollTimer);
                                        return;
                                    }
                                    this.attempts++;
                                    fetch('/notes/' + this.id + '/status')
                                        .then(res => {
                                            if (!res.ok) throw new Error('HTTP ' + res.status);
                                            return res.json();
                                        })
                                        .then(data => {
                                            this.status = data.status;
                                            if (data.title) this.title = data.title;
                                            if (data.summary) this.summary = data.summary;
                                            if (data.tags) this.tags = data.tags;
                                            if (data.status === 'completed' || data.status === 'failed') {
                                                clearInterval(this.pollTimer);
                                            }
                                        })
                                        .catch(() => {
                                            if (this.attempts >= 5) clearInterval(this.pollTimer);
                                        });
                                },
                                init() {
                                    if (this.status === 'pending' || this.status === 'processing') {
                                        this.pollTimer = setInterval(() => this.checkStatus(), 1500);
                                    }
                                },
                                destroy() {
                                    if (this.pollTimer) clearInterval(this.pollTimer);
                                }
                            }"
                            @click="if (!$event.target.closest('button') && !$event.target.closest('form') && !$event.target.closest('a')) window.location.href = '/notes/' + id"
                            class="ruled-card rounded-lg border {{ $note->is_pinned ? 'border-brass dark:border-brass-mid ring-1 ring-brass-mid/40' : 'border-[#9E9B8E] dark:border-desk-rule' }} shadow-[0_8px_20px_rgba(24,24,27,0.06)] hover:border-vermilion dark:hover:border-vermilion-dark transition-colors flex flex-col overflow-hidden group cursor-pointer"
                        >
                            <!-- Card Header Bar -->
                            <div class="px-5 py-3 border-b border-hairline dark:border-desk-rule flex items-center justify-between gap-2 bg-rag/80 dark:bg-desk-card/80">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="font-mono text-[11px] font-medium text-vermilion dark:text-vermilion-dark tabular-nums shrink-0">CARD #{{ str_pad((string) $note->id, 3, '0', STR_PAD_LEFT) }}</span>

                                    <template x-if="status === 'completed'">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10.5px] font-mono uppercase bg-[#EBF3EC] dark:bg-[#19281D] text-[#1E5631] dark:text-[#78C28B] border border-[#BBD3C0] dark:border-[#2C4A33]">
                                            Completed
                                        </span>
                                    </template>

                                    <template x-if="status === 'processing'">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10.5px] font-mono uppercase bg-[#FCF2E2] dark:bg-[#2B2113] text-[#853E0D] dark:text-brass-mid border border-brass-mid">
                                            <svg class="w-3 h-3 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                            </svg>
                                            Processing
                                        </span>
                                    </template>

                                    <template x-if="status === 'failed'">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10.5px] font-mono uppercase bg-[#FBEAE8] dark:bg-[#311714] text-vermilion dark:text-vermilion-dark border border-[#E5ABA5] dark:border-[#6B2820]">
                                            Failed
                                        </span>
                                    </template>

                                    <template x-if="status === 'pending'">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10.5px] font-mono uppercase bg-rag-deep dark:bg-desk-elevated text-ink-body dark:text-brass-mid border border-hairline dark:border-desk-rule">
                                            Queued
                                        </span>
                                    </template>
                                </div>

                                <div class="flex items-center gap-1 shrink-0">
                                    <form action="{{ route('notes.pin', $note) }}" method="POST" class="inline" @click.stop>
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="p-1 rounded transition {{ $note->is_pinned ? 'text-brass dark:text-brass-mid' : 'text-ink-muted dark:text-[#9A9688] hover:text-brass dark:hover:text-brass-mid' }}" title="{{ $note->is_pinned ? 'Unpin Note' : 'Pin Note' }}">
                                            <svg class="w-4 h-4" fill="{{ $note->is_pinned ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                            </svg>
                                        </button>
                                    </form>

                                    <a href="{{ route('notes.edit', $note) }}" @click.stop class="p-1 rounded text-ink-muted dark:text-[#9A9688] hover:text-carbon dark:hover:text-[#F4F3EB] transition" title="Edit Note">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>

                                    <form action="{{ route('notes.destroy', $note) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this note?');" class="inline" @click.stop>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 rounded text-ink-muted dark:text-[#9A9688] hover:text-vermilion dark:hover:text-vermilion-dark transition" title="Delete Note">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Card Ruled Body -->
                            <div class="p-5 flex-1">
                                @if ($note->notebook)
                                    <div class="mb-2">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-mono border border-hairline dark:border-desk-rule bg-rag-deep dark:bg-desk-elevated text-ink-body dark:text-[#C5C1B4]">
                                            {{ $note->notebook->name }}
                                        </span>
                                    </div>
                                @endif

                                <h3 class="font-sans font-bold text-carbon dark:text-[#F4F3EB] text-[18px] leading-snug group-hover:text-vermilion dark:group-hover:text-vermilion-dark transition-colors line-clamp-2">
                                    <a :href="'/notes/' + id" x-text="title" class="hover:underline"></a>
                                </h3>

                                <p class="font-serif text-[14px] text-ink-body dark:text-[#C5C1B4] mt-2.5 line-clamp-3 leading-relaxed" x-text="summary">
                                </p>
                            </div>

                            <!-- Real-Time Clickable Tags -->
                            <div class="px-5 py-3 bg-rag-deep/75 dark:bg-desk-elevated/75 border-t border-hairline dark:border-desk-rule flex flex-wrap gap-1.5 min-h-[42px] items-center">
                                <template x-for="t in tags" :key="t">
                                    <a
                                        :href="'{{ route('notes.index') }}?tag=' + encodeURIComponent(t)"
                                        @click.stop
                                        class="inline-block px-2 py-0.5 rounded text-[11.5px] font-mono bg-rag dark:bg-desk text-ink-body dark:text-[#C5C1B4] border border-[#CBC8BA] dark:border-desk-rule hover:border-vermilion hover:text-vermilion dark:hover:border-vermilion-dark dark:hover:text-vermilion-dark transition"
                                        x-text="'#' + t"
                                    >
                                    </a>
                                </template>
                                <template x-if="tags.length === 0">
                                    <span class="font-mono text-[11px] text-ink-muted dark:text-[#9A9688] italic" x-text="status === 'completed' || status === 'failed' ? 'No tags indexed' : 'Indexing AI tags...'"></span>
                                </template>
                            </div>

                            <!-- Card Footer -->
                            <div class="px-5 py-2.5 border-t border-hairline dark:border-desk-rule flex items-center justify-between text-xs font-mono text-ink-muted dark:text-[#9A9688] bg-rag dark:bg-desk-card">
                                <span class="tabular-nums">{{ Str::wordCount($note->content) }} words</span>
                                <a :href="'/notes/' + id" class="text-vermilion dark:text-vermilion-dark hover:underline font-medium inline-flex items-center gap-1">
                                    Read Card &rarr;
                                </a>
                            </div>

                        </div>
                    @endforeach
                </div>

                @if ($notes->hasPages())
                    <div class="mt-8">
                        {{ $notes->links() }}
                    </div>
                @endif
            @endif

        </div>

        <!-- New Notebook Modal -->
        <div x-show="showNewNotebookModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-carbon/60">
            <div @click.away="showNewNotebookModal = false" class="ruled-card rounded-lg shadow-[0_18px_40px_rgba(24,24,27,0.2)] max-w-md w-full p-6 border border-[#9E9B8E] dark:border-desk-rule">
                <h3 class="font-sans font-bold text-lg text-carbon dark:text-[#F4F3EB] pb-3 mb-4 border-b border-hairline dark:border-desk-rule">Create New Notebook</h3>

                <form action="{{ route('notebooks.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block font-mono text-xs uppercase tracking-[0.08em] font-medium text-ink-body dark:text-[#C5C1B4] mb-1.5">Notebook Name</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            maxlength="50"
                            placeholder="e.g. Infrastructure, Reading, Research"
                            class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] text-sm focus:border-vermilion focus:ring focus:ring-vermilion/20"
                        />
                        @error('name')
                            <p class="mt-1 text-xs text-vermilion dark:text-vermilion-dark">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-mono text-xs uppercase tracking-[0.08em] font-medium text-ink-body dark:text-[#C5C1B4] mb-1.5">Color</label>
                            <select name="color" class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] text-sm focus:border-vermilion">
                                @foreach ($notebookColors as $key => $cfg)
                                    <option value="{{ $key }}" {{ old('color', 'indigo') === $key ? 'selected' : '' }}>{{ $cfg['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-mono text-xs uppercase tracking-[0.08em] font-medium text-ink-body dark:text-[#C5C1B4] mb-1.5">Icon</label>
                            <select name="icon" class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] text-sm focus:border-vermilion">
                                @foreach ($notebookIcons as $key => $emoji)
                                    <option value="{{ $key }}" {{ old('icon', 'folder') === $key ? 'selected' : '' }}>{{ ucfirst($key) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2.5 pt-3 border-t border-hairline dark:border-desk-rule">
                        <button
                            type="button"
                            @click="showNewNotebookModal = false"
                            class="px-4 py-2 rounded text-sm font-medium text-ink-body dark:text-[#C5C1B4] border border-hairline dark:border-desk-rule hover:bg-rag-deep dark:hover:bg-desk-elevated"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            class="px-5 py-2 rounded bg-vermilion hover:bg-vermilion-hover dark:bg-vermilion-dark dark:hover:bg-vermilion text-[#FAF7F0] text-sm font-medium transition"
                        >
                            Create Notebook
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit / Delete Notebook Modal -->
        <div x-show="showEditNotebookModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-carbon/60">
            <div @click.away="showEditNotebookModal = false" class="ruled-card rounded-lg shadow-[0_18px_40px_rgba(24,24,27,0.2)] max-w-md w-full p-6 border border-[#9E9B8E] dark:border-desk-rule">
                <h3 class="font-sans font-bold text-lg text-carbon dark:text-[#F4F3EB] pb-3 mb-4 border-b border-hairline dark:border-desk-rule">Manage Notebook</h3>

                <form :action="'/notebooks/' + editNotebook.id" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block font-mono text-xs uppercase tracking-[0.08em] font-medium text-ink-body dark:text-[#C5C1B4] mb-1.5">Notebook Name</label>
                        <input
                            type="text"
                            name="name"
                            x-model="editNotebook.name"
                            required
                            maxlength="50"
                            class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] text-sm focus:border-vermilion focus:ring focus:ring-vermilion/20"
                        />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-mono text-xs uppercase tracking-[0.08em] font-medium text-ink-body dark:text-[#C5C1B4] mb-1.5">Color</label>
                            <select name="color" x-model="editNotebook.color" class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] text-sm focus:border-vermilion">
                                @foreach ($notebookColors as $key => $cfg)
                                    <option value="{{ $key }}">{{ $cfg['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-mono text-xs uppercase tracking-[0.08em] font-medium text-ink-body dark:text-[#C5C1B4] mb-1.5">Icon</label>
                            <select name="icon" x-model="editNotebook.icon" class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] text-sm focus:border-vermilion">
                                @foreach ($notebookIcons as $key => $emoji)
                                    <option value="{{ $key }}">{{ ucfirst($key) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-hairline dark:border-desk-rule">
                        <button
                            type="button"
                            @click="if (confirm('Delete this notebook? Notes inside will be kept in All Notes.')) $refs.deleteNotebookForm.submit()"
                            class="px-3 py-1.5 rounded text-xs font-mono uppercase tracking-wider text-vermilion dark:text-vermilion-dark hover:bg-[#FBEAE8] dark:hover:bg-[#311714] transition"
                        >
                            Delete Notebook
                        </button>
                        <div class="flex gap-2">
                            <button
                                type="button"
                                @click="showEditNotebookModal = false"
                                class="px-4 py-2 rounded text-sm font-medium text-ink-body dark:text-[#C5C1B4] border border-hairline dark:border-desk-rule hover:bg-rag-deep dark:hover:bg-desk-elevated"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                class="px-5 py-2 rounded bg-vermilion hover:bg-vermilion-hover dark:bg-vermilion-dark dark:hover:bg-vermilion text-[#FAF7F0] text-sm font-medium transition"
                            >
                                Save
                            </button>
                        </div>
                    </div>
                </form>

                <form x-ref="deleteNotebookForm" :action="'/notebooks/' + editNotebook.id" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
