@props([
    'name' => 'content',
    'initialContent' => '',
    'draftKey' => 'sb_draft_new',
    'rows' => 11,
    'placeholder' => 'Type or paste rough notes here... (Markdown and [[Wiki-Links]] supported)',
    'wikiCandidates' => [],
    'autofocus' => false,
])

<div
    x-data="{
        tab: 'write',
        content: @js((string) $initialContent),
        draftKey: @js($draftKey),
        savedDraftAvailable: false,
        savedDraftValue: '',
        candidates: @js($wikiCandidates),
        wikiOpen: false,
        wikiQuery: '',
        wikiStartPos: -1,
        init() {
            try {
                const stored = localStorage.getItem(this.draftKey);
                if (stored && stored.trim() !== '' && stored !== this.content) {
                    this.savedDraftAvailable = true;
                    this.savedDraftValue = stored;
                }
            } catch (e) {}

            const form = this.$el.closest('form');
            if (form) {
                form.addEventListener('submit', () => {
                    try { localStorage.removeItem(this.draftKey); } catch (e) {}
                });
            }
        },
        persistDraft() {
            try {
                if (this.content.trim() === '') {
                    localStorage.removeItem(this.draftKey);
                } else {
                    localStorage.setItem(this.draftKey, this.content);
                }
            } catch (e) {}
        },
        restoreDraft() {
            this.content = this.savedDraftValue;
            this.savedDraftAvailable = false;
        },
        discardDraft() {
            this.savedDraftAvailable = false;
            try { localStorage.removeItem(this.draftKey); } catch (e) {}
        },
        wordCount() {
            const trimmed = this.content.trim();
            return trimmed === '' ? 0 : trimmed.split(/\s+/).length;
        },
        wrapSelection(prefix, suffix, fallbackText) {
            const el = this.$refs.editorTextarea;
            if (!el) return;
            const start = el.selectionStart;
            const end = el.selectionEnd;
            const selected = this.content.slice(start, end) || fallbackText;
            this.content = this.content.slice(0, start) + prefix + selected + suffix + this.content.slice(end);
            this.persistDraft();
            this.$nextTick(() => {
                el.focus();
                el.setSelectionRange(start + prefix.length, start + prefix.length + selected.length);
            });
        },
        insertLinePrefix(prefix) {
            const el = this.$refs.editorTextarea;
            if (!el) return;
            const start = el.selectionStart;
            const lineStart = this.content.lastIndexOf('\n', start - 1) + 1;
            this.content = this.content.slice(0, lineStart) + prefix + this.content.slice(lineStart);
            this.persistDraft();
            this.$nextTick(() => {
                el.focus();
                el.setSelectionRange(start + prefix.length, start + prefix.length);
            });
        },
        handleInput() {
            this.persistDraft();
            const el = this.$refs.editorTextarea;
            if (!el) return;
            const cursor = el.selectionStart;
            const before = this.content.slice(0, cursor);
            const match = before.match(/\[\[([^\[\]\n]{0,60})$/);
            if (match && this.candidates.length > 0) {
                this.wikiOpen = true;
                this.wikiQuery = match[1].toLowerCase();
                this.wikiStartPos = cursor - match[1].length - 2;
            } else {
                this.wikiOpen = false;
            }
        },
        filteredWiki() {
            if (!this.wikiQuery) return this.candidates.slice(0, 6);
            return this.candidates
                .filter(c => c.title.toLowerCase().includes(this.wikiQuery) || c.code.toLowerCase().includes(this.wikiQuery))
                .slice(0, 6);
        },
        selectWiki(candidate) {
            const el = this.$refs.editorTextarea;
            if (!el || this.wikiStartPos < 0) return;
            const cursor = el.selectionStart;
            const replacement = '[[' + candidate.title + ']]';
            this.content = this.content.slice(0, this.wikiStartPos) + replacement + this.content.slice(cursor);
            this.wikiOpen = false;
            this.persistDraft();
            this.$nextTick(() => {
                el.focus();
                const pos = this.wikiStartPos + replacement.length;
                el.setSelectionRange(pos, pos);
            });
        },
        renderPreview() {
            const esc = (s) => s
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/&quot;/g, '&quot;');

            const lines = this.content.split(/\r?\n/);
            let html = '';
            let inList = false;
            let inCode = false;

            const formatInline = (text) => {
                let out = esc(text);
                out = out.replace(/\[\[([^\[\]]+)\]\]/g, '<span class=\'font-mono text-[0.875em] px-1.5 py-0.5 rounded bg-[#FCF2E2] dark:bg-[#2B2113] border border-[#E7A95C] text-[#853E0D] dark:text-[#E7A95C]\'>[[$1]]</span>');
                out = out.replace(/`([^`]+)`/g, '<code>$1</code>');
                out = out.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
                out = out.replace(/\*([^*]+)\*/g, '<em>$1</em>');
                return out;
            };

            for (const rawLine of lines) {
                if (rawLine.trim().startsWith('```')) {
                    if (inList) { html += '</ul>'; inList = false; }
                    if (!inCode) { html += '<pre><code>'; inCode = true; }
                    else { html += '</code></pre>'; inCode = false; }
                    continue;
                }
                if (inCode) {
                    html += esc(rawLine) + '\n';
                    continue;
                }

                const line = rawLine.trim();
                if (line === '') {
                    if (inList) { html += '</ul>'; inList = false; }
                    continue;
                }
                if (/^###\s+/.test(line)) {
                    if (inList) { html += '</ul>'; inList = false; }
                    html += '<h3>' + formatInline(line.replace(/^###\s+/, '')) + '</h3>';
                } else if (/^##\s+/.test(line)) {
                    if (inList) { html += '</ul>'; inList = false; }
                    html += '<h2>' + formatInline(line.replace(/^##\s+/, '')) + '</h2>';
                } else if (/^#\s+/.test(line)) {
                    if (inList) { html += '</ul>'; inList = false; }
                    html += '<h1>' + formatInline(line.replace(/^#\s+/, '')) + '</h1>';
                } else if (/^>\s+/.test(line)) {
                    if (inList) { html += '</ul>'; inList = false; }
                    html += '<blockquote>' + formatInline(line.replace(/^>\s+/, '')) + '</blockquote>';
                } else if (/^[-*]\s+\[( |x|X)\]\s+/.test(line)) {
                    if (!inList) { html += '<ul>'; inList = true; }
                    const checked = /^[-*]\s+\[(x|X)\]/.test(line);
                    const text = line.replace(/^[-*]\s+\[( |x|X)\]\s+/, '');
                    html += '<li>' + (checked ? '&#9745; ' : '&#9744; ') + formatInline(text) + '</li>';
                } else if (/^[-*]\s+/.test(line)) {
                    if (!inList) { html += '<ul>'; inList = true; }
                    html += '<li>' + formatInline(line.replace(/^[-*]\s+/, '')) + '</li>';
                } else {
                    if (inList) { html += '</ul>'; inList = false; }
                    html += '<p>' + formatInline(line) + '</p>';
                }
            }
            if (inList) html += '</ul>';
            if (inCode) html += '</code></pre>';
            return html || '<p class=\'italic text-ink-muted dark:text-[#9A9688]\'>Nothing to preview yet...</p>';
        }
    }"
    class="relative"
>
    <!-- Saved Draft Recovery Banner -->
    <div x-show="savedDraftAvailable" x-cloak class="mb-3 p-3 rounded bg-[#FCF2E2] dark:bg-[#2B2113] border border-brass-mid text-xs flex flex-wrap items-center justify-between gap-2">
        <span class="text-[#853E0D] dark:text-brass-mid font-medium">Unsaved local draft found for this card.</span>
        <div class="flex items-center gap-2">
            <button type="button" @click="restoreDraft()" class="px-2.5 py-1 rounded bg-brass text-[#FAF7F0] font-mono text-[11px] hover:opacity-90">Restore Draft</button>
            <button type="button" @click="discardDraft()" class="px-2.5 py-1 rounded border border-brass-border/40 text-[#853E0D] dark:text-brass-mid font-mono text-[11px]">Discard</button>
        </div>
    </div>

    <!-- Editor Toolbar & Write/Preview Tabs -->
    <div class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 rounded-t border border-b-0 border-[#BDBAA9] dark:border-desk-rule bg-rag-deep dark:bg-desk-elevated">
        <div class="flex items-center gap-1">
            <button type="button" @click="tab = 'write'" :class="tab === 'write' ? 'bg-rag dark:bg-desk-card text-carbon dark:text-[#F4F3EB] border-hairline dark:border-desk-rule' : 'text-ink-muted dark:text-[#9A9688] border-transparent'" class="px-2.5 py-1 rounded border font-mono text-[11px] uppercase tracking-wider transition">
                Write
            </button>
            <button type="button" @click="tab = 'preview'" :class="tab === 'preview' ? 'bg-rag dark:bg-desk-card text-carbon dark:text-[#F4F3EB] border-hairline dark:border-desk-rule' : 'text-ink-muted dark:text-[#9A9688] border-transparent'" class="px-2.5 py-1 rounded border font-mono text-[11px] uppercase tracking-wider transition">
                Preview
            </button>
        </div>

        <div x-show="tab === 'write'" class="flex flex-wrap items-center gap-1">
            <button type="button" @click="wrapSelection('**', '**', 'bold')" class="px-2 py-1 rounded text-xs font-mono text-ink-body dark:text-[#C5C1B4] hover:bg-rag dark:hover:bg-desk" title="Bold">B</button>
            <button type="button" @click="wrapSelection('*', '*', 'italic')" class="px-2 py-1 rounded text-xs font-mono italic text-ink-body dark:text-[#C5C1B4] hover:bg-rag dark:hover:bg-desk" title="Italic">I</button>
            <button type="button" @click="insertLinePrefix('## ')" class="px-2 py-1 rounded text-xs font-mono text-ink-body dark:text-[#C5C1B4] hover:bg-rag dark:hover:bg-desk" title="Heading">H2</button>
            <button type="button" @click="insertLinePrefix('- ')" class="px-2 py-1 rounded text-xs font-mono text-ink-body dark:text-[#C5C1B4] hover:bg-rag dark:hover:bg-desk" title="Bullet List">&bull; List</button>
            <button type="button" @click="insertLinePrefix('- [ ] ')" class="px-2 py-1 rounded text-xs font-mono text-ink-body dark:text-[#C5C1B4] hover:bg-rag dark:hover:bg-desk" title="Checklist">[ ] Task</button>
            <button type="button" @click="insertLinePrefix('> ')" class="px-2 py-1 rounded text-xs font-mono text-ink-body dark:text-[#C5C1B4] hover:bg-rag dark:hover:bg-desk" title="Quote">&gt; Quote</button>
            <button type="button" @click="wrapSelection('`', '`', 'code')" class="px-2 py-1 rounded text-xs font-mono text-ink-body dark:text-[#C5C1B4] hover:bg-rag dark:hover:bg-desk" title="Inline Code">&lt;/&gt;</button>
            <button type="button" @click="wrapSelection('[[', ']]', 'Card Title')" class="px-2 py-1 rounded text-xs font-mono text-vermilion dark:text-vermilion-dark hover:bg-rag dark:hover:bg-desk" title="Insert Wiki-Link">[[Link]]</button>
        </div>
    </div>

    <!-- Write Area -->
    <div x-show="tab === 'write'" class="relative">
        <textarea
            x-ref="editorTextarea"
            id="content"
            name="{{ $name }}"
            rows="{{ $rows }}"
            required
            @if ($autofocus) autofocus @endif
            x-model="content"
            @input="handleInput()"
            placeholder="{{ $placeholder }}"
            class="w-full rounded-b border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] placeholder:text-ink-muted dark:placeholder:text-[#9A9688] focus:border-vermilion focus:ring focus:ring-vermilion/20 font-mono leading-relaxed p-4 text-[15px]"
        >{{ $initialContent }}</textarea>

        <!-- [[Wiki-Link]] Autocomplete Popover -->
        <div
            x-show="wikiOpen && filteredWiki().length > 0"
            x-cloak
            class="absolute left-4 bottom-3 z-30 w-80 max-w-[calc(100%-2rem)] rounded-md border border-[#9E9B8E] dark:border-desk-rule bg-rag dark:bg-desk-card shadow-lg overflow-hidden"
        >
            <div class="px-3 py-1.5 border-b border-hairline dark:border-desk-rule font-mono text-[10px] uppercase tracking-wider text-ink-muted dark:text-[#9A9688]">
                Link Existing Card
            </div>
            <template x-for="item in filteredWiki()" :key="item.id">
                <button
                    type="button"
                    @click="selectWiki(item)"
                    class="w-full text-left px-3 py-2 text-xs hover:bg-rag-deep dark:hover:bg-desk-elevated flex items-center justify-between gap-2 border-b last:border-b-0 border-hairline/60 dark:border-desk-rule/60"
                >
                    <span class="font-sans font-medium text-carbon dark:text-[#F4F3EB] truncate" x-text="item.title"></span>
                    <span class="font-mono text-[10.5px] text-vermilion dark:text-vermilion-dark shrink-0" x-text="'#' + item.code"></span>
                </button>
            </template>
        </div>
    </div>

    <!-- Live Markdown Preview -->
    <div
        x-show="tab === 'preview'"
        x-cloak
        class="min-h-[260px] rounded-b border border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk p-5 markdown-body max-w-none"
        x-html="renderPreview()"
    ></div>

    <!-- Live Stats Footer -->
    <div class="mt-2 flex items-center justify-between font-mono text-[11px] text-ink-muted dark:text-[#9A9688]">
        <span>Type <code class="px-1 py-0.5 rounded bg-rag-deep dark:bg-desk-elevated">[[</code> to link another card &middot; Drafts auto-save locally</span>
        <span class="tabular-nums">
            <span x-text="wordCount()"></span> words &middot; <span x-text="content.length"></span> chars
        </span>
    </div>
</div>
