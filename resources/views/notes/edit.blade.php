<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-sans font-bold text-xl text-carbon dark:text-[#F4F3EB] leading-tight flex items-center gap-2.5">
                <svg class="w-5 h-5 text-vermilion dark:text-vermilion-dark shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                </svg>
                {{ __('Edit Note') }}
            </h2>
            <a href="{{ route('notes.show', $note) }}" class="font-mono text-xs uppercase tracking-wider text-ink-muted dark:text-[#9A9688] hover:text-vermilion dark:hover:text-vermilion-dark transition flex items-center gap-1.5">
                &larr; Back to Card
            </a>
        </div>
    </x-slot>

    <div class="py-10 min-h-screen transition-colors duration-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="ruled-card rounded-lg border border-[#9E9B8E] dark:border-desk-rule shadow-[0_12px_28px_rgba(24,24,27,0.08)] p-6 sm:p-8">
                <div class="flex items-center justify-between pb-3 mb-6 border-b border-hairline dark:border-desk-rule font-mono text-[11px] tracking-[0.09em] uppercase text-ink-muted dark:text-[#9A9688]">
                    <span>EDIT NOTE</span>
                    <span class="text-vermilion dark:text-vermilion-dark font-medium tabular-nums">CARD #{{ str_pad((string) $note->id, 3, '0', STR_PAD_LEFT) }}</span>
                </div>

                <form method="POST" action="{{ route('notes.update', $note) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="title" class="block font-mono text-xs uppercase tracking-[0.08em] font-medium text-ink-body dark:text-[#C5C1B4] mb-2">
                            Title
                        </label>
                        <input
                            id="title"
                            type="text"
                            name="title"
                            value="{{ old('title', $note->title) }}"
                            placeholder="Leave blank to let AI generate a title on re-analyze"
                            class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] text-sm focus:border-vermilion focus:ring focus:ring-vermilion/20 p-2.5"
                        />
                        @error('title')
                            <p class="mt-2 text-sm text-vermilion dark:text-vermilion-dark font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="notebook_id" class="block font-mono text-xs uppercase tracking-[0.08em] font-medium text-ink-body dark:text-[#C5C1B4] mb-2">
                                Notebook
                            </label>
                            <select
                                id="notebook_id"
                                name="notebook_id"
                                class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] text-sm focus:border-vermilion focus:ring focus:ring-vermilion/20 p-2.5"
                            >
                                <option value="">None (General)</option>
                                @foreach ($notebooks as $nb)
                                    <option value="{{ $nb->id }}" {{ old('notebook_id', $note->notebook_id) == $nb->id ? 'selected' : '' }}>
                                        {{ $nb->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('notebook_id')
                                <p class="mt-2 text-sm text-vermilion dark:text-vermilion-dark font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tags" class="block font-mono text-xs uppercase tracking-[0.08em] font-medium text-ink-body dark:text-[#C5C1B4] mb-2">
                                Tags (comma-separated)
                            </label>
                            <input
                                id="tags"
                                type="text"
                                name="tags"
                                value="{{ old('tags', $note->tags->pluck('name')->implode(', ')) }}"
                                placeholder="e.g. laravel, architecture, ideas"
                                class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] text-sm font-mono focus:border-vermilion focus:ring focus:ring-vermilion/20 p-2.5"
                            />
                            @error('tags')
                                <p class="mt-2 text-sm text-vermilion dark:text-vermilion-dark font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="content" class="block font-mono text-xs uppercase tracking-[0.08em] font-medium text-ink-body dark:text-[#C5C1B4] mb-2">
                            Content (Markdown supported)
                        </label>
                        <textarea
                            id="content"
                            name="content"
                            rows="12"
                            required
                            class="w-full rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] focus:border-vermilion focus:ring focus:ring-vermilion/20 font-mono leading-relaxed p-4 text-[15px]"
                        >{{ old('content', $note->content) }}</textarea>
                        @error('content')
                            <p class="mt-2 text-sm text-vermilion dark:text-vermilion-dark font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-3 pt-4 border-t border-hairline dark:border-desk-rule">
                        <a href="{{ route('notes.show', $note) }}" class="px-4 py-2 rounded border border-[#9E9B8E] dark:border-desk-rule bg-rag dark:bg-desk-card text-ink-body dark:text-[#C5C1B4] hover:bg-rag-deep dark:hover:bg-desk-elevated text-sm font-medium transition">
                            Cancel
                        </a>

                        <button type="submit" name="reanalyze" value="0" class="px-4 py-2 rounded border border-brass-border/40 dark:border-brass-mid/40 bg-rag-deep dark:bg-desk-elevated text-carbon dark:text-[#F4F3EB] hover:border-brass dark:hover:border-brass-mid text-sm font-medium transition">
                            Save Changes
                        </button>

                        <button type="submit" name="reanalyze" value="1" class="inline-flex items-center gap-2 px-5 py-2 rounded bg-vermilion hover:bg-vermilion-hover dark:bg-vermilion-dark dark:hover:bg-vermilion text-[#FAF7F0] font-sans font-medium text-sm transition">
                            Save & Re-analyze with AI
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
