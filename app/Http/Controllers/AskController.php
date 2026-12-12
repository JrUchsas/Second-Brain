<?php

namespace App\Http\Controllers;

use App\Http\Requests\AskBrainRequest;
use App\Models\Note;
use App\Services\OpenAIService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AskController extends Controller
{
    /**
     * Show the "Ask Your Second Brain" Q&A interface.
     */
    public function index(): View
    {
        $notebooks = auth()->user()->notebooks()->get();
        $suggestedTags = auth()->user()
            ->notes()
            ->with('tags')
            ->latest()
            ->take(20)
            ->get()
            ->flatMap(fn (Note $note) => $note->tags->pluck('name'))
            ->countBy()
            ->sortDesc()
            ->keys()
            ->take(5)
            ->values();

        return view('ask', [
            'notebooks' => $notebooks,
            'suggestedTags' => $suggestedTags,
            'question' => null,
            'selectedNotebookId' => null,
            'result' => null,
            'sourceNotes' => collect(),
        ]);
    }

    /**
     * Answer a question by retrieving relevant user notes and synthesizing a cited response.
     */
    public function ask(AskBrainRequest $request, OpenAIService $openAIService): View|JsonResponse
    {
        $validated = $request->validated();
        $question = trim($validated['question']);
        $notebookId = $validated['notebook_id'] ?? null;

        $contextNotes = $this->retrieveRelevantNotes($question, $notebookId ? (string) $notebookId : null);
        $result = $openAIService->answerQuestion($question, $contextNotes);

        $cards = $contextNotes->map(fn (Note $note): array => [
            'id' => (string) $note->id,
            'short_code' => $note->shortCode(),
            'title' => $note->title ?: 'Untitled Note',
            'summary' => $note->summary ?: Str::limit($note->content, 140),
            'notebook' => $note->notebook?->name,
            'tags' => $note->tags->pluck('name')->all(),
            'url' => route('notes.show', $note),
        ])->values()->all();

        if ($request->wantsJson()) {
            return response()->json([
                'question' => $question,
                'answer' => $result['answer'],
                'source' => $result['source'],
                'cards' => $cards,
            ]);
        }

        $notebooks = auth()->user()->notebooks()->get();
        $suggestedTags = auth()->user()
            ->notes()
            ->with('tags')
            ->latest()
            ->take(20)
            ->get()
            ->flatMap(fn (Note $note) => $note->tags->pluck('name'))
            ->countBy()
            ->sortDesc()
            ->keys()
            ->take(5)
            ->values();

        return view('ask', [
            'notebooks' => $notebooks,
            'suggestedTags' => $suggestedTags,
            'question' => $question,
            'selectedNotebookId' => $notebookId ? (string) $notebookId : null,
            'result' => $result,
            'sourceNotes' => $contextNotes,
        ]);
    }

    /**
     * Rank user notes against question terms using weighted keyword overlap.
     *
     * @return Collection<int, Note>
     */
    protected function retrieveRelevantNotes(string $question, ?string $notebookId = null): Collection
    {
        preg_match_all('/[\p{L}\p{N}]{2,}/u', mb_strtolower($question), $matches);
        $stopWords = [
            'what', 'when', 'where', 'which', 'who', 'why', 'how', 'does', 'did', 'are', 'was', 'were',
            'the', 'and', 'for', 'with', 'about', 'from', 'into', 'that', 'this', 'have', 'has', 'had',
            'you', 'your', 'my', 'me', 'notes', 'note', 'tell', 'show', 'find', 'explain', 'summarize',
        ];
        $terms = array_values(array_unique(array_diff($matches[0] ?? [], $stopWords)));

        $query = auth()->user()
            ->notes()
            ->with(['tags', 'notebook']);

        if (! empty($notebookId)) {
            $query->where('notebook_id', $notebookId);
        }

        $candidates = $query->latest()->take(200)->get();

        if (empty($terms)) {
            return $candidates->take(5)->values();
        }

        return $candidates
            ->map(function (Note $note) use ($terms): array {
                $title = mb_strtolower((string) $note->title);
                $summary = mb_strtolower((string) $note->summary);
                $content = mb_strtolower((string) $note->content);
                $ideas = mb_strtolower((string) $note->ai_ideas);
                $tags = mb_strtolower($note->tags->pluck('name')->implode(' '));

                $score = 0;
                foreach ($terms as $term) {
                    if (str_contains($title, $term)) {
                        $score += 5;
                    }
                    if (str_contains($tags, $term)) {
                        $score += 4;
                    }
                    if (str_contains($summary, $term)) {
                        $score += 3;
                    }
                    if (str_contains($content, $term) || str_contains($ideas, $term)) {
                        $score += 2;
                    }
                }

                return ['note' => $note, 'score' => $score];
            })
            ->filter(fn (array $item): bool => $item['score'] > 0)
            ->sortByDesc('score')
            ->take(6)
            ->pluck('note')
            ->values();
    }
}
