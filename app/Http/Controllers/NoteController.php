<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteNotebookRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Jobs\AnalyzeNote;
use App\Models\Note;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NoteController extends Controller
{
    /**
     * Display a listing of the user's notes, filtered by notebook or tag if selected.
     */
    public function index(Request $request): View
    {
        $notebookId = $request->query('notebook');
        $activeTag = trim((string) $request->query('tag', ''));

        $query = auth()->user()
            ->notes()
            ->with(['tags', 'linkedNotes', 'notebook']);

        if (! empty($notebookId)) {
            $query->where('notebook_id', $notebookId);
        }

        if ($activeTag !== '') {
            $tagIds = Tag::where('name', strtolower($activeTag))->pluck('id')->all();
            $query->whereIn('tag_ids', $tagIds ?: ['__none__']);
        }

        $notes = $query
            ->orderByDesc('is_pinned')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $notebooks = auth()->user()->notebooks()->withCount('notes')->get();

        return view('notes.index', [
            'notes' => $notes,
            'notebooks' => $notebooks,
            'activeNotebookId' => ! empty($notebookId) ? (string) $notebookId : null,
            'activeTag' => $activeTag !== '' ? strtolower($activeTag) : null,
            'searchQuery' => null,
        ]);
    }

    /**
     * Show the form for creating a new note.
     */
    public function create(): View
    {
        $notebooks = auth()->user()->notebooks()->get();

        return view('notes.create', [
            'notebooks' => $notebooks,
        ]);
    }

    /**
     * Store a newly created note in storage and queue asynchronous AI analysis.
     */
    public function store(StoreNoteRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        /** @var Note $note */
        $note = auth()->user()->notes()->create([
            'content' => $validated['content'],
            'notebook_id' => $validated['notebook_id'] ?? null,
            'status' => 'pending',
        ]);

        AnalyzeNote::dispatch($note);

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

        $note->load(['tags', 'linkedNotes', 'notebook']);
        $notebooks = auth()->user()->notebooks()->get();

        return view('notes.show', [
            'note' => $note,
            'notebooks' => $notebooks,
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
     * Re-run AI analysis on an existing note.
     */
    public function reanalyze(Note $note): RedirectResponse
    {
        $this->authorize('update', $note);

        $note->update(['status' => 'pending']);

        AnalyzeNote::dispatch($note, refreshTitle: true);

        return redirect()
            ->route('notes.show', $note)
            ->with('status', 'Note queued for fresh AI analysis.');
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

        $title = $note->title ?: 'Untitled Note';
        $tags = $note->tags->pluck('name')->map(fn (string $t) => "#{$t}")->implode(' ');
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

        $filename = Str::slug($title ?: 'note-'.$note->id).'.md';

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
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

        return view('graph', [
            'notebooks' => $notebooks,
        ]);
    }

    /**
     * Return nodes and edges for the Knowledge Graph visualization.
     */
    public function graphData(Request $request): JsonResponse
    {
        $notebookId = $request->query('notebook');

        $notesQuery = auth()->user()
            ->notes()
            ->with(['tags', 'linkedNotes', 'notebook']);

        if (! empty($notebookId)) {
            $notesQuery->where('notebook_id', $notebookId);
        }

        $notes = $notesQuery->get();
        $visibleNoteIds = $notes->pluck('id')->flip();

        $nodes = [];
        $edges = [];
        $addedTagIds = [];
        $addedLinkPairs = [];

        foreach ($notes as $note) {
            $noteColor = $note->notebook ? $note->notebook->hexColor() : '#6366f1';

            $nodes[] = [
                'id' => 'note_'.$note->id,
                'label' => Str::limit($note->title ?? 'Untitled Note', 36),
                'full_title' => $note->title ?? 'Untitled Note',
                'summary' => $note->summary ?? Str::limit($note->content, 140),
                'notebook' => $note->notebook?->name,
                'tags' => $note->tags->pluck('name')->all(),
                'group' => 'notes',
                'note_id' => $note->id,
                'color' => $noteColor,
                'shape' => 'dot',
                'size' => 20,
            ];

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

            foreach ($note->linkedNotes as $linked) {
                if (! isset($visibleNoteIds[$linked->id])) {
                    continue;
                }

                $pairKey = strcmp((string) $note->id, (string) $linked->id) <= 0
                    ? $note->id.'_'.$linked->id
                    : $linked->id.'_'.$note->id;
                if (isset($addedLinkPairs[$pairKey])) {
                    continue;
                }

                $addedLinkPairs[$pairKey] = true;
                $edges[] = [
                    'from' => 'note_'.$note->id,
                    'to' => 'note_'.$linked->id,
                    'color' => ['color' => '#6366f1', 'highlight' => '#4f46e5'],
                    'width' => 2,
                ];
            }
        }

        return response()->json([
            'nodes' => $nodes,
            'edges' => $edges,
        ]);
    }

    /**
     * Search user's notes across title, summary, content, ai_ideas, and tags.
     */
    public function search(Request $request): View
    {
        $query = trim((string) $request->input('q'));
        $notebooks = auth()->user()->notebooks()->withCount('notes')->get();

        if ($query === '') {
            $notes = auth()->user()
                ->notes()
                ->with(['tags', 'linkedNotes', 'notebook'])
                ->orderByDesc('is_pinned')
                ->latest()
                ->paginate(12)
                ->withQueryString();

            return view('notes.index', [
                'notes' => $notes,
                'notebooks' => $notebooks,
                'activeNotebookId' => null,
                'activeTag' => null,
                'searchQuery' => null,
            ]);
        }

        $matchingIds = Note::search($query)
            ->where('user_id', auth()->id())
            ->keys()
            ->all();

        $notesQuery = auth()->user()
            ->notes()
            ->with(['tags', 'linkedNotes', 'notebook'])
            ->where(function ($q) use ($query, $matchingIds) {
                if (! empty($matchingIds)) {
                    $q->whereIn('id', $matchingIds)->orWhere(function ($sub) use ($query) {
                        $this->applyLikeSearch($sub, $query);
                    });
                } else {
                    $this->applyLikeSearch($q, $query);
                }
            });

        $notes = $notesQuery
            ->orderByDesc('is_pinned')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('notes.index', [
            'notes' => $notes,
            'notebooks' => $notebooks,
            'activeNotebookId' => null,
            'activeTag' => null,
            'searchQuery' => $query,
        ]);
    }

    /**
     * Remove the specified note from storage.
     */
    public function destroy(Note $note): RedirectResponse
    {
        $this->authorize('delete', $note);

        $note->tags()->detach();
        $note->linkedNotes()->detach();
        $note->delete();

        return redirect()
            ->route('notes.index')
            ->with('status', 'Note deleted successfully.');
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
}
