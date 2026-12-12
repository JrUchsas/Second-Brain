<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateTagRequest;
use App\Models\Note;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TagController extends Controller
{
    /**
     * Display the user's tag directory with per-tag note counts.
     */
    public function index(Request $request): View|JsonResponse
    {
        $userNotes = auth()->user()
            ->notes()
            ->with('tags')
            ->get(['id', 'tag_ids']);

        $counts = [];
        foreach ($userNotes as $note) {
            foreach ($note->tags as $tag) {
                $id = (string) $tag->id;
                if (! isset($counts[$id])) {
                    $counts[$id] = [
                        'id' => $id,
                        'name' => $tag->name,
                        'count' => 0,
                    ];
                }
                $counts[$id]['count']++;
            }
        }

        $tags = collect(array_values($counts))
            ->sortByDesc('count')
            ->values();

        if ($request->wantsJson()) {
            return response()->json(['tags' => $tags->all()]);
        }

        return view('tags.index', [
            'tags' => $tags,
        ]);
    }

    /**
     * Rename or merge a tag across the authenticated user's notes.
     */
    public function update(UpdateTagRequest $request, Tag $tag): RedirectResponse
    {
        $newName = Str::limit(ltrim(trim(strtolower($request->validated()['name'])), '#'), 50, '');
        if ($newName === '') {
            return redirect()->back()->withErrors(['name' => 'Please enter a valid tag name.']);
        }

        if ($newName === $tag->name) {
            return redirect()->route('tags.index')->with('status', 'Tag name unchanged.');
        }

        $targetTag = Tag::firstOrCreate(['name' => $newName]);

        $affectedNotes = Note::query()
            ->where('user_id', auth()->id())
            ->whereIn('tag_ids', [$tag->id])
            ->get();

        foreach ($affectedNotes as $note) {
            $note->tags()->detach($tag->id);
            $note->tags()->syncWithoutDetaching([$targetTag->id]);
            $note->load('tags');
            $note->syncBidirectionalLinks();
            $note->searchable();
        }

        if ($tag->notes()->withTrashed()->count() === 0) {
            $tag->delete();
        }

        return redirect()
            ->route('tags.index')
            ->with('status', "Updated #{$tag->name} to #{$newName} across {$affectedNotes->count()} card(s).");
    }

    /**
     * Remove a tag from all of the authenticated user's notes.
     */
    public function destroy(Tag $tag): RedirectResponse
    {
        $affectedNotes = Note::query()
            ->where('user_id', auth()->id())
            ->whereIn('tag_ids', [$tag->id])
            ->get();

        foreach ($affectedNotes as $note) {
            $note->tags()->detach($tag->id);
            $note->load('tags');
            $note->syncBidirectionalLinks();
            $note->searchable();
        }

        if ($tag->notes()->withTrashed()->count() === 0) {
            $tag->delete();
        }

        return redirect()
            ->route('tags.index')
            ->with('status', "Removed #{$tag->name} from {$affectedNotes->count()} card(s).");
    }
}
