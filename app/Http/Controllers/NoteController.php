<?php

namespace App\Http\Controllers;

use App\Http\Requests\BulkNoteActionRequest;
use App\Http\Requests\ImportNotesRequest;
use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteNotebookRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Jobs\AnalyzeNote;
use App\Models\Note;
use App\Models\NoteRevision;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class NoteController extends Controller
{
    /**
     * Display a listing of the user's notes with combined notebook, tag, status, search, and sort filters.
     */
    public function index(Request $request): View
    {
        return $this->renderNotesListing($request, trim((string) $request->query('q', '')));
    }

    /**
     * Search user's notes across title, summary, content, ai_ideas, tasks, and tags.
     */
    public function search(Request $request): View
    {
        return $this->renderNotesListing($request, trim((string) $request->input('q', '')));
    }

    /**
     * Show the form for creating a new note.
     */
    public function create(Request $request): View
    {
        $notebooks = auth()->user()->notebooks()->get();

        return view('notes.create', [
            'notebooks' => $notebooks,
            'prefillTitle' => trim((string) $request->query('title', '')),
            'wikiCandidates' => $this->wikiLinkCandidates(),
        ]);
    }

    /**
     * Store a newly created note in storage and queue asynchronous AI analysis.
     */
    public function store(StoreNoteRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $title = isset($validated['title']) && trim((string) $validated['title']) !== ''
            ? trim((string) $validated['title'])
            : null;

        /** @var Note $note */
        $note = auth()->user()->notes()->create([
            'title' => $title,
            'content' => $validated['content'],
            'notebook_id' => $validated['notebook_id'] ?? null,
            'status' => 'pending',
        ]);

        $note->syncBidirectionalLinks();
        AnalyzeNote::dispatch($note, refreshTitle: $title === null);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'id' => (string) $note->id,
                'url' => route('notes.show', $note),
            ], 201);
        }

        return redirect()
            ->route('notes.index')
            ->with('status', 'Note submitted! Watch the real-time AI processing on your dashboard.');
    }

    /**
     * Display the specified note.
     */
    public function show(Note $note): View
    {
        $this->authorize('view', $note);

        $note->load(['tags', 'linkedNotes', 'notebook', 'revisions']);
        $notebooks = auth()->user()->notebooks()->get();

        return view('notes.show', [
            'note' => $note,
            'notebooks' => $notebooks,
            'renderedContent' => $note->renderMarkdownWithWikiLinks(),
        ]);
    }

    /**
     * Show the form for editing the specified note.
     */
    public function edit(Note $note): View
    {
        $this->authorize('update', $note);

        $note->load(['tags', 'notebook']);
        $notebooks = auth()->user()->notebooks()->get();

        return view('notes.edit', [
            'note' => $note,
            'notebooks' => $notebooks,
            'wikiCandidates' => $this->wikiLinkCandidates((string) $note->id),
        ]);
    }

    /**
     * Update the specified note in storage and optionally re-run AI analysis.
     */
    public function update(UpdateNoteRequest $request, Note $note): RedirectResponse
    {
        $validated = $request->validated();
        $reanalyze = (bool) ($validated['reanalyze'] ?? false);
        $title = isset($validated['title']) && trim($validated['title']) !== ''
            ? trim($validated['title'])
            : null;

        $note->recordRevision('manual_edit');

        $note->update([
            'title' => $title,
            'content' => $validated['content'],
            'notebook_id' => $validated['notebook_id'] ?? null,
            'status' => $reanalyze ? 'pending' : $note->status,
        ]);

        if (! $reanalyze) {
            $tagIds = $this->parseTagIds((string) ($validated['tags'] ?? ''));
            $note->tags()->sync($tagIds);
            $note->load('tags');
            $note->syncBidirectionalLinks();
            $note->searchable();

            return redirect()
                ->route('notes.show', $note)
                ->with('status', 'Note updated successfully!');
        }

        AnalyzeNote::dispatch($note, refreshTitle: $title === null);

        return redirect()
            ->route('notes.show', $note)
            ->with('status', 'Note saved and queued for AI re-analysis.');
    }

    /**
     * Re-run AI analysis on an existing note after saving a revision snapshot.
     */
    public function reanalyze(Note $note): RedirectResponse
    {
        $this->authorize('update', $note);

        $note->recordRevision('before_reanalyze');
        $note->update(['status' => 'pending']);

        AnalyzeNote::dispatch($note, refreshTitle: true);

        return redirect()
            ->route('notes.show', $note)
            ->with('status', 'Note queued for fresh AI analysis.');
    }

    /**
     * Restore a previous note revision snapshot.
     */
    public function restoreRevision(Note $note, NoteRevision $revision): RedirectResponse
    {
        $this->authorize('update', $note);

        if ((string) $revision->note_id !== (string) $note->id) {
            abort(404);
        }

        $note->recordRevision('before_restore');

        $note->update([
            'title' => $revision->title,
            'content' => $revision->content,
            'summary' => $revision->summary,
            'ai_ideas' => $revision->ai_ideas,
            'tasks' => $revision->tasks ?? [],
            'status' => 'completed',
        ]);

        $tagIds = $this->parseTagIds(implode(',', (array) ($revision->tags ?? [])));
        $note->tags()->sync($tagIds);
        $note->load('tags');
        $note->syncBidirectionalLinks();
        $note->searchable();

        return redirect()
            ->route('notes.show', $note)
            ->with('status', 'Restored previous note revision.');
    }

    /**
     * Toggle the completion state of an extracted task item on a note.
     */
    public function toggleTask(Request $request, Note $note, int $index): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $note);

        $tasks = $note->normalizedTasks();
        if (! isset($tasks[$index])) {
            abort(404);
        }

        $tasks[$index]['done'] = ! $tasks[$index]['done'];
        $note->update(['tasks' => $tasks]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'tasks' => $tasks,
            ]);
        }

        return redirect()->back();
    }

    /**
     * Toggle the pinned state of a note.
     */
    public function togglePin(Note $note): RedirectResponse
    {
        $this->authorize('update', $note);

        $note->update(['is_pinned' => ! $note->is_pinned]);

        return redirect()
            ->back()
            ->with('status', $note->is_pinned ? 'Note pinned to top.' : 'Note unpinned.');
    }

    /**
     * Export the note as a downloadable Markdown file.
     */
    public function export(Note $note): Response
    {
        $this->authorize('view', $note);

        $note->load(['tags', 'notebook']);
        $markdown = $this->formatNoteAsMarkdown($note);
        $filename = Str::slug(($note->title ?: 'note-'.$note->id)).'.md';

        return response($markdown, 200, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Import Markdown or plain text files as new notes.
     */
    public function import(ImportNotesRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $notebookId = $validated['notebook_id'] ?? null;
        $runAi = (bool) ($validated['run_ai'] ?? true);
        $count = 0;

        foreach ($request->file('files', []) as $file) {
            $raw = (string) file_get_contents($file->getRealPath());
            $parsed = $this->parseImportedMarkdown($raw, pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));

            if (trim($parsed['content']) === '') {
                continue;
            }

            /** @var Note $note */
            $note = auth()->user()->notes()->create([
                'title' => $parsed['title'],
                'content' => $parsed['content'],
                'notebook_id' => $notebookId ?: null,
                'status' => $runAi ? 'pending' : 'completed',
                'analysis_source' => $runAi ? null : 'imported',
            ]);

            if (! empty($parsed['tags'])) {
                $tagIds = $this->parseTagIds(implode(',', $parsed['tags']));
                $note->tags()->sync($tagIds);
                $note->load('tags');
            }

            $note->syncBidirectionalLinks();
            $note->searchable();

            if ($runAi) {
                AnalyzeNote::dispatch($note, refreshTitle: empty($parsed['title']));
            }

            $count++;
        }

        return redirect()
            ->route('notes.index')
            ->with('status', "Imported {$count} note(s) into your slipbox.");
    }

    /**
     * Execute bulk actions on user-owned notes (move notebook, add tag, trash, or ZIP export).
     */
    public function bulkAction(BulkNoteActionRequest $request): RedirectResponse|BinaryFileResponse
    {
        $validated = $request->validated();
        $notes = Note::query()
            ->where('user_id', auth()->id())
            ->whereIn('id', $validated['note_ids'])
            ->with(['tags', 'notebook'])
            ->get();

        if ($notes->isEmpty()) {
            return redirect()->route('notes.index')->with('status', 'No matching notes selected.');
        }

        $action = $validated['action'];

        if ($action === 'move_notebook') {
            $notebookId = $validated['notebook_id'] ?: null;
            foreach ($notes as $note) {
                $note->update(['notebook_id' => $notebookId]);
            }

            return redirect()->back()->with('status', "Moved {$notes->count()} card(s) to notebook.");
        }

        if ($action === 'add_tag') {
            $tagIds = $this->parseTagIds((string) ($validated['tag'] ?? ''));
            if (empty($tagIds)) {
                return redirect()->back()->withErrors(['tag' => 'Please provide at least one tag name.']);
            }

            foreach ($notes as $note) {
                $note->tags()->syncWithoutDetaching($tagIds);
                $note->load('tags');
                $note->syncBidirectionalLinks();
                $note->searchable();
            }

            return redirect()->back()->with('status', "Added tag(s) to {$notes->count()} card(s).");
        }

        if ($action === 'trash') {
            foreach ($notes as $note) {
                $note->delete();
            }

            return redirect()->back()->with('status', "Moved {$notes->count()} card(s) to Trash.");
        }

        return $this->exportZipBundle($notes);
    }

    /**
     * Move an existing note to a different notebook.
     */
    public function updateNotebook(Note $note, UpdateNoteNotebookRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $note->update([
            'notebook_id' => $validated['notebook_id'] ?: null,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'notebook_id' => $note->notebook_id,
            ]);
        }

        return redirect()->back()->with('status', 'Moved note to notebook!');
    }

    /**
     * Check the status of a specific note for live real-time polling.
     */
    public function status(Note $note): JsonResponse
    {
        $this->authorize('view', $note);

        $note->load(['tags', 'notebook']);

        return response()->json([
            'id' => $note->id,
            'status' => $note->status,
            'analysis_source' => $note->analysis_source,
            'title' => $note->title ?? 'Untitled Note',
            'summary' => $note->summary ?? Str::limit($note->content, 140),
            'tags' => $note->tags->pluck('name')->all(),
            'notebook' => $note->notebook ? $note->notebook->name : null,
        ]);
    }

    /**
     * Render the Interactive 2D Knowledge Graph page.
     */
    public function graph(): View
    {
        $notebooks = auth()->user()->notebooks()->get();
        $tags = $this->collectUserTagDirectory();

        return view('graph', [
            'notebooks' => $notebooks,
            'tags' => $tags,
        ]);
    }

    /**
     * Return nodes and edges for the Knowledge Graph visualization.
     */
    public function graphData(Request $request): JsonResponse
    {
        $notebookId = $request->query('notebook');
        $tagFilter = trim(strtolower((string) $request->query('tag', '')));
        $includeTags = $request->query('include_tags', '1') !== '0';

        $notesQuery = auth()->user()
            ->notes()
            ->with(['tags', 'linkedNotes', 'notebook']);

        if (! empty($notebookId)) {
            $notesQuery->where('notebook_id', $notebookId);
        }

        if ($tagFilter !== '') {
            $tagIds = Tag::where('name', $tagFilter)->pluck('id')->all();
            $notesQuery->whereIn('tag_ids', $tagIds ?: ['__none__']);
        }

        $notes = $notesQuery->get();
        $visibleNoteIds = $notes->pluck('id')->flip();

        $nodes = [];
        $edges = [];
        $addedTagIds = [];
        $addedLinkPairs = [];

        foreach ($notes as $note) {
            $noteColor = $note->notebook ? $note->notebook->hexColor() : '#C73827';
            $visibleLinks = $note->linkedNotes->filter(fn (Note $l): bool => isset($visibleNoteIds[$l->id]));
            $degree = $visibleLinks->count() + ($includeTags ? $note->tags->count() : 0);

            $nodes[] = [
                'id' => 'note_'.$note->id,
                'label' => Str::limit($note->title ?? 'Untitled Note', 36),
                'full_title' => $note->title ?? 'Untitled Note',
                'short_code' => $note->shortCode(),
                'summary' => $note->summary ?? Str::limit($note->content, 140),
                'notebook' => $note->notebook?->name,
                'tags' => $note->tags->pluck('name')->all(),
                'link_count' => $visibleLinks->count(),
                'group' => 'notes',
                'note_id' => $note->id,
                'color' => $noteColor,
                'shape' => 'dot',
                'size' => min(30, 16 + ($degree * 2)),
            ];

            if ($includeTags) {
                foreach ($note->tags as $tag) {
                    $tagNodeId = 'tag_'.$tag->id;
                    if (! isset($addedTagIds[$tag->id])) {
                        $nodes[] = [
                            'id' => $tagNodeId,
                            'label' => '#'.$tag->name,
                            'tag_name' => $tag->name,
                            'group' => 'tags',
                            'color' => '#10b981',
                            'shape' => 'ellipse',
                            'size' => 14,
                        ];
                        $addedTagIds[$tag->id] = true;
                    }

                    $edges[] = [
                        'from' => 'note_'.$note->id,
                        'to' => $tagNodeId,
                        'color' => ['color' => '#cbd5e1', 'highlight' => '#818cf8'],
                    ];
                }
            }

            $wikiIds = array_map('strval', (array) ($note->wiki_linked_note_ids ?? []));
            foreach ($visibleLinks as $linked) {
                $pairKey = strcmp((string) $note->id, (string) $linked->id) <= 0
                    ? $note->id.'_'.$linked->id
                    : $linked->id.'_'.$note->id;
                if (isset($addedLinkPairs[$pairKey])) {
                    continue;
                }

                $addedLinkPairs[$pairKey] = true;
                $sharedTags = $note->sharedTagNames($linked->tags);
                $linkedWikiIds = array_map('strval', (array) ($linked->wiki_linked_note_ids ?? []));
                $isWikiLink = in_array((string) $linked->id, $wikiIds, true)
                    || in_array((string) $note->id, $linkedWikiIds, true);

                $reasons = [];
                if ($isWikiLink) {
                    $reasons[] = 'Wiki-link [[...]]';
                }
                if (! empty($sharedTags)) {
                    $reasons[] = 'Shared: '.implode(', ', array_map(fn (string $t): string => '#'.$t, $sharedTags));
                }

                $edges[] = [
                    'from' => 'note_'.$note->id,
                    'to' => 'note_'.$linked->id,
                    'title' => ! empty($reasons) ? implode(' · ', $reasons) : 'Linked cards',
                    'link_type' => $isWikiLink ? 'wiki' : 'tag',
                    'color' => ['color' => '#6366f1', 'highlight' => '#4f46e5'],
                    'width' => $isWikiLink ? 3 : 2,
                ];
            }
        }

        return response()->json([
            'nodes' => $nodes,
            'edges' => $edges,
        ]);
    }

    /**
     * Soft-delete (move to Trash) the specified note.
     */
    public function destroy(Note $note): RedirectResponse
    {
        $this->authorize('delete', $note);

        $note->delete();

        return redirect()
            ->route('notes.index')
            ->with('status', 'Note moved to Trash.');
    }

    /**
     * Display soft-deleted notes in the Trash drawer.
     */
    public function trash(): View
    {
        $trashedNotes = auth()->user()
            ->notes()
            ->onlyTrashed()
            ->with(['tags', 'notebook'])
            ->latest('deleted_at')
            ->paginate(12);

        return view('notes.trash', [
            'notes' => $trashedNotes,
        ]);
    }

    /**
     * Restore a soft-deleted note from Trash.
     */
    public function restore(string $id): RedirectResponse
    {
        /** @var Note $note */
        $note = Note::onlyTrashed()->findOrFail($id);
        $this->authorize('restore', $note);

        $note->restore();
        $note->load('tags');
        $note->syncBidirectionalLinks();
        $note->searchable();

        return redirect()
            ->route('notes.show', $note)
            ->with('status', 'Note restored from Trash.');
    }

    /**
     * Permanently delete a trashed note and clean up its pivots and revisions.
     */
    public function forceDelete(string $id): RedirectResponse
    {
        /** @var Note $note */
        $note = Note::onlyTrashed()->findOrFail($id);
        $this->authorize('forceDelete', $note);

        $this->permanentlyDeleteNote($note);

        return redirect()
            ->route('notes.trash')
            ->with('status', 'Note permanently deleted.');
    }

    /**
     * Permanently delete all notes currently in the authenticated user's Trash.
     */
    public function emptyTrash(): RedirectResponse
    {
        $trashed = auth()->user()->notes()->onlyTrashed()->get();
        foreach ($trashed as $note) {
            $this->permanentlyDeleteNote($note);
        }

        return redirect()
            ->route('notes.trash')
            ->with('status', 'Trash emptied.');
    }

    /**
     * Render the shared notes index/search listing with combined filters and sorting.
     */
    protected function renderNotesListing(Request $request, string $searchQuery): View
    {
        $notebookId = $request->query('notebook');
        $activeTag = trim((string) $request->query('tag', ''));
        $statusFilter = trim((string) $request->query('status', 'all'));
        $sort = trim((string) $request->query('sort', 'pinned_latest'));

        $query = auth()->user()
            ->notes()
            ->with(['tags', 'linkedNotes', 'notebook']);

        if (! empty($notebookId)) {
            if ($notebookId === '__none__') {
                $query->whereNull('notebook_id');
            } else {
                $query->where('notebook_id', $notebookId);
            }
        }

        if ($activeTag !== '') {
            $tagIds = Tag::where('name', strtolower($activeTag))->pluck('id')->all();
            $query->whereIn('tag_ids', $tagIds ?: ['__none__']);
        }

        if ($statusFilter === 'pinned') {
            $query->where('is_pinned', true);
        } elseif (in_array($statusFilter, ['completed', 'pending', 'processing', 'failed'], true)) {
            $query->where('status', $statusFilter);
        } elseif ($statusFilter === 'uncategorized') {
            $query->whereNull('notebook_id');
        }

        if ($searchQuery !== '') {
            $matchingIds = [];
            if (config('scout.driver') !== 'collection') {
                $matchingIds = Note::search($searchQuery)
                    ->where('user_id', auth()->id())
                    ->keys()
                    ->all();
            }

            $query->where(function (Builder $q) use ($searchQuery, $matchingIds): void {
                if (! empty($matchingIds)) {
                    $q->whereIn('id', $matchingIds)->orWhere(function (Builder $sub) use ($searchQuery): void {
                        $this->applyLikeSearch($sub, $searchQuery);
                    });
                } else {
                    $this->applyLikeSearch($q, $searchQuery);
                }
            });
        }

        match ($sort) {
            'latest' => $query->latest(),
            'oldest' => $query->oldest(),
            'updated' => $query->orderByDesc('updated_at'),
            'title' => $query->orderBy('title'),
            default => $query->orderByDesc('is_pinned')->latest(),
        };

        $notes = $query
            ->paginate(12)
            ->withQueryString();

        $notebooks = auth()->user()->notebooks()->withCount('notes')->get();
        $tagDirectory = $this->collectUserTagDirectory();
        $trashCount = auth()->user()->notes()->onlyTrashed()->count();

        return view('notes.index', [
            'notes' => $notes,
            'notebooks' => $notebooks,
            'tagDirectory' => $tagDirectory,
            'trashCount' => $trashCount,
            'activeNotebookId' => ! empty($notebookId) ? (string) $notebookId : null,
            'activeTag' => $activeTag !== '' ? strtolower($activeTag) : null,
            'statusFilter' => $statusFilter,
            'sort' => $sort,
            'searchQuery' => $searchQuery !== '' ? $searchQuery : null,
        ]);
    }

    /**
     * Apply text search filters across note fields and matching tags.
     */
    protected function applyLikeSearch(Builder $queryBuilder, string $term): void
    {
        $matchingTagIds = Tag::where('name', 'like', "%{$term}%")->pluck('id')->all();

        $queryBuilder->where('title', 'like', "%{$term}%")
            ->orWhere('summary', 'like', "%{$term}%")
            ->orWhere('content', 'like', "%{$term}%")
            ->orWhere('ai_ideas', 'like', "%{$term}%");

        if (! empty($matchingTagIds)) {
            $queryBuilder->orWhereIn('tag_ids', $matchingTagIds);
        }
    }

    /**
     * Parse a comma-separated tag list into persisted Tag IDs.
     *
     * @return list<int|string>
     */
    protected function parseTagIds(string $rawTags): array
    {
        $names = array_filter(array_unique(array_map(
            fn (string $tag): string => ltrim(trim(strtolower($tag)), '#'),
            explode(',', $rawTags)
        )));

        $tagIds = [];
        foreach ($names as $name) {
            if ($name !== '') {
                $tagIds[] = Tag::firstOrCreate(['name' => Str::limit($name, 50, '')])->id;
            }
        }

        return $tagIds;
    }

    /**
     * Format a note and its AI enrichment into clean Markdown for single or ZIP export.
     */
    protected function formatNoteAsMarkdown(Note $note): string
    {
        $title = $note->title ?: 'Untitled Note';
        $tags = $note->tags->pluck('name')->map(fn (string $t): string => "#{$t}")->implode(' ');
        $lines = ["# {$title}", ''];

        if ($note->notebook) {
            $lines[] = "**Notebook:** {$note->notebook->name}";
        }
        if ($tags !== '') {
            $lines[] = "**Tags:** {$tags}";
        }
        $lines[] = "**Created:** {$note->created_at->toDateTimeString()}";
        $lines[] = '';

        if (! empty($note->summary)) {
            $lines[] = '> **AI Summary:** '.$note->summary;
            $lines[] = '';
        }

        $lines[] = $note->content;

        if (! empty($note->ai_ideas)) {
            $lines[] = '';
            $lines[] = '---';
            $lines[] = '### AI Generated Ideas & Key Takeaways';
            $lines[] = '';
            $lines[] = $note->ai_ideas;
        }

        $tasks = $note->normalizedTasks();
        if (! empty($tasks)) {
            $lines[] = '';
            $lines[] = '### Action Items';
            $lines[] = '';
            foreach ($tasks as $task) {
                $mark = $task['done'] ? 'x' : ' ';
                $lines[] = "- [{$mark}] {$task['text']}";
            }
        }

        return implode("\n", $lines);
    }

    /**
     * Package multiple notes into a downloadable ZIP archive of Markdown files.
     *
     * @param  Collection<int, Note>  $notes
     */
    protected function exportZipBundle(Collection $notes): BinaryFileResponse
    {
        $tmpPath = tempnam(sys_get_temp_dir(), 'sb_export_');
        $zipPath = $tmpPath.'.zip';
        @unlink($tmpPath);

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Unable to create export archive.');
        }

        $usedNames = [];
        foreach ($notes as $note) {
            $base = Str::slug($note->title ?: 'note-'.$note->shortCode()) ?: 'note-'.$note->shortCode();
            $filename = $base.'.md';
            if (isset($usedNames[$filename])) {
                $filename = $base.'-'.$note->shortCode().'.md';
            }
            $usedNames[$filename] = true;

            $zip->addFromString($filename, $this->formatNoteAsMarkdown($note));
        }

        $zip->close();

        return response()
            ->download($zipPath, 'second-brain-notes.zip', ['Content-Type' => 'application/zip'])
            ->deleteFileAfterSend(true);
    }

    /**
     * Parse optional YAML frontmatter or top H1 heading from an imported Markdown/text file.
     *
     * @return array{title: string|null, content: string, tags: list<string>}
     */
    protected function parseImportedMarkdown(string $raw, string $fallbackName): array
    {
        $title = null;
        $tags = [];
        $body = trim($raw);

        if (preg_match('/\A---\R(.*?)\R---\R(.*)\z/s', $body, $m)) {
            $frontmatter = $m[1];
            $body = trim($m[2]);

            if (preg_match('/^title:\s*["\']?(.+?)["\']?\s*$/m', $frontmatter, $tm)) {
                $title = trim($tm[1]);
            }

            if (preg_match('/^tags:\s*\[([^\]]+)\]\s*$/m', $frontmatter, $tgm)) {
                foreach (explode(',', $tgm[1]) as $tagItem) {
                    $clean = ltrim(trim($tagItem, " \t\"'#"), '#');
                    if ($clean !== '') {
                        $tags[] = strtolower($clean);
                    }
                }
            }
        }

        if ($title === null && preg_match('/^\#\s+(.+)$/m', $body, $hm)) {
            $title = trim($hm[1]);
        }

        if ($title === null && trim($fallbackName) !== '') {
            $title = Str::title(str_replace(['-', '_'], ' ', $fallbackName));
        }

        return [
            'title' => $title !== '' ? $title : null,
            'content' => $body,
            'tags' => array_values(array_unique($tags)),
        ];
    }

    /**
     * Permanently remove a note along with its pivots and revision snapshots.
     */
    protected function permanentlyDeleteNote(Note $note): void
    {
        $note->tags()->detach();
        $note->linkedNotes()->detach();
        $note->revisions()->delete();
        $note->forceDelete();
    }

    /**
     * Collect the authenticated user's tags with note counts for filtering and graph controls.
     *
     * @return Collection<int, array{name: string, count: int}>
     */
    protected function collectUserTagDirectory(): Collection
    {
        $userNotes = auth()->user()
            ->notes()
            ->with('tags')
            ->get(['id', 'tag_ids']);

        $counts = [];
        foreach ($userNotes as $note) {
            foreach ($note->tags as $tag) {
                $name = $tag->name;
                $counts[$name] = ($counts[$name] ?? 0) + 1;
            }
        }

        return collect($counts)
            ->map(fn (int $count, string $name): array => ['name' => $name, 'count' => $count])
            ->sortByDesc('count')
            ->values();
    }

    /**
     * Retrieve lightweight card titles and codes for [[Wiki-Link]] editor autocomplete.
     *
     * @return list<array{id: string, title: string, code: string}>
     */
    protected function wikiLinkCandidates(?string $excludeId = null): array
    {
        return auth()->user()
            ->notes()
            ->when($excludeId !== null, fn (Builder $q) => $q->where('id', '!=', $excludeId))
            ->latest()
            ->take(100)
            ->get(['id', 'title'])
            ->map(fn (Note $n): array => [
                'id' => (string) $n->id,
                'title' => $n->title ?: 'Card #'.$n->shortCode(),
                'code' => $n->shortCode(),
            ])
            ->values()
            ->all();
    }
}
