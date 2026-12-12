<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable;
use MongoDB\Laravel\Eloquent\Model;

class Note extends Model
{
    use HasFactory, Searchable, SoftDeletes;

    /**
     * Generic meta-tags that should not automatically create noisy all-to-all graph links.
     *
     * @var list<string>
     */
    public const GENERIC_LINK_STOP_TAGS = [
        'notes',
        'note',
        'knowledge',
        'ideas',
        'idea',
        'general',
        'invalid-input',
    ];

    protected $fillable = [
        'user_id',
        'notebook_id',
        'title',
        'content',
        'summary',
        'ai_ideas',
        'tasks',
        'analysis_source',
        'status',
        'is_pinned',
        'tag_ids',
        'linked_note_ids',
        'wiki_linked_note_ids',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'tasks' => 'array',
            'wiki_linked_note_ids' => 'array',
        ];
    }

    /**
     * Get the user that owns the note.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the notebook that contains the note.
     *
     * @return BelongsTo<Notebook, $this>
     */
    public function notebook(): BelongsTo
    {
        return $this->belongsTo(Notebook::class);
    }

    /**
     * Get the tags associated with the note.
     *
     * @return BelongsToMany<Tag, $this>
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, null, 'note_ids', 'tag_ids');
    }

    /**
     * Get the self-referential linked notes.
     *
     * @return BelongsToMany<Note, $this>
     */
    public function linkedNotes(): BelongsToMany
    {
        return $this->belongsToMany(Note::class, null, 'linked_note_ids', 'linked_note_ids');
    }

    /**
     * Get saved revision snapshots for this note.
     *
     * @return HasMany<NoteRevision, $this>
     */
    public function revisions(): HasMany
    {
        return $this->hasMany(NoteRevision::class)->latest();
    }

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        $this->loadMissing('tags');

        $taskText = collect($this->tasks ?? [])
            ->map(fn (mixed $item): string => is_array($item) ? (string) ($item['text'] ?? '') : (string) $item)
            ->implode(' ');

        return [
            'id' => (string) $this->id,
            'user_id' => (string) $this->user_id,
            'title' => (string) $this->title,
            'summary' => (string) $this->summary,
            'content' => (string) $this->content,
            'ai_ideas' => (string) $this->ai_ideas,
            'tasks' => $taskText,
            'tags' => $this->tags->pluck('name')->implode(' '),
        ];
    }

    /**
     * Format a compact card identifier suffix suitable for ObjectId or numeric keys.
     */
    public function shortCode(): string
    {
        $raw = (string) $this->id;

        return strlen($raw) > 6
            ? strtoupper(substr($raw, -6))
            : str_pad($raw, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Capture a snapshot revision of the current note state before destructive overwrites.
     */
    public function recordRevision(string $reason = 'manual_edit'): NoteRevision
    {
        $this->loadMissing('tags');

        return $this->revisions()->create([
            'user_id' => $this->user_id,
            'title' => $this->title,
            'content' => $this->content,
            'summary' => $this->summary,
            'ai_ideas' => $this->ai_ideas,
            'tasks' => $this->tasks ?? [],
            'tags' => $this->tags->pluck('name')->values()->all(),
            'reason' => $reason,
        ]);
    }

    /**
     * Extract target note IDs referenced via [[Wiki-Link]] syntax inside note content.
     *
     * @return list<string>
     */
    public function extractWikiLinkTargetIds(): array
    {
        if (! preg_match_all('/\[\[([^\[\]\r\n]{1,160})\]\]/', (string) $this->content, $matches)) {
            return [];
        }

        $references = array_values(array_unique(array_filter(array_map(
            fn (string $ref): string => trim($ref),
            $matches[1]
        ))));

        if (empty($references)) {
            return [];
        }

        $userNotes = self::query()
            ->where('user_id', $this->user_id)
            ->where('id', '!=', $this->id)
            ->get(['id', 'title']);

        $byLowerTitle = [];
        $byShortCode = [];
        foreach ($userNotes as $candidate) {
            if (! empty($candidate->title)) {
                $byLowerTitle[mb_strtolower(trim($candidate->title))] = (string) $candidate->id;
            }
            $byShortCode[strtoupper($candidate->shortCode())] = (string) $candidate->id;
        }

        $targetIds = [];
        foreach ($references as $ref) {
            $normalized = mb_strtolower($ref);
            $codeCandidate = strtoupper(ltrim(str_ireplace('CARD #', '', $ref), '# '));

            if (isset($byLowerTitle[$normalized])) {
                $targetIds[] = $byLowerTitle[$normalized];
            } elseif (isset($byShortCode[$codeCandidate])) {
                $targetIds[] = $byShortCode[$codeCandidate];
            }
        }

        return array_values(array_unique($targetIds));
    }

    /**
     * Render Markdown content safely while converting [[Wiki-Links]] into clickable internal card links.
     */
    public function renderMarkdownWithWikiLinks(): string
    {
        $markdownOptions = [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ];

        $userNotes = self::query()
            ->where('user_id', $this->user_id)
            ->get(['id', 'title']);

        $byLowerTitle = [];
        $byShortCode = [];
        foreach ($userNotes as $candidate) {
            if (! empty($candidate->title)) {
                $byLowerTitle[mb_strtolower(trim($candidate->title))] = $candidate;
            }
            $byShortCode[strtoupper($candidate->shortCode())] = $candidate;
        }

        $tokens = [];
        $tokenized = preg_replace_callback('/\[\[([^\[\]\r\n]{1,160})\]\]/', function (array $m) use (&$tokens, $byLowerTitle, $byShortCode): string {
            $rawRef = trim($m[1]);
            $normalized = mb_strtolower($rawRef);
            $codeCandidate = strtoupper(ltrim(str_ireplace('CARD #', '', $rawRef), '# '));
            $target = $byLowerTitle[$normalized] ?? $byShortCode[$codeCandidate] ?? null;

            $placeholder = 'SBWIKILINK'.count($tokens).'TOKEN';
            if ($target) {
                $url = e(route('notes.show', $target));
                $label = e($target->title ?: $rawRef);
                $code = e($target->shortCode());
                $tokens[$placeholder] = "<a href=\"{$url}\" class=\"sb-wiki-link\" title=\"CARD #{$code}\">[[{$label}]]</a>";
            } else {
                $createUrl = e(route('notes.create', ['title' => $rawRef]));
                $label = e($rawRef);
                $tokens[$placeholder] = "<a href=\"{$createUrl}\" class=\"sb-wiki-link-missing\" title=\"Create card for {$label}\">[[{$label}]]</a>";
            }

            return $placeholder;
        }, (string) $this->content) ?? (string) $this->content;

        $html = Str::markdown($tokenized, $markdownOptions);

        return strtr($html, $tokens);
    }

    /**
     * Synchronize bidirectional note links using explicit [[wiki-links]] and ranked tag overlap.
     */
    public function syncBidirectionalLinks(): void
    {
        $wikiTargetIds = $this->extractWikiLinkTargetIds();
        $currentWiki = array_values(array_map('strval', (array) ($this->wiki_linked_note_ids ?? [])));

        if ($wikiTargetIds !== $currentWiki) {
            $this->updateQuietly(['wiki_linked_note_ids' => $wikiTargetIds]);
        }

        $incomingWikiIds = self::query()
            ->where('user_id', $this->user_id)
            ->where('id', '!=', $this->id)
            ->whereIn('wiki_linked_note_ids', [(string) $this->id])
            ->pluck('id')
            ->map(fn (mixed $id): string => (string) $id)
            ->all();

        $this->loadMissing('tags');
        $meaningfulTagIds = $this->tags
            ->reject(fn (Tag $tag): bool => in_array(strtolower($tag->name), self::GENERIC_LINK_STOP_TAGS, true))
            ->pluck('id')
            ->all();

        if (empty($meaningfulTagIds)) {
            $meaningfulTagIds = array_values(array_filter((array) ($this->tag_ids ?? [])));
        }

        $tagLinkedIds = [];
        if (! empty($meaningfulTagIds)) {
            $candidates = self::query()
                ->where('user_id', $this->user_id)
                ->where('id', '!=', $this->id)
                ->whereIn('tag_ids', $meaningfulTagIds)
                ->get(['id', 'tag_ids']);

            $scored = $candidates->map(function (Note $candidate) use ($meaningfulTagIds): array {
                $candidateTagIds = array_map('strval', (array) ($candidate->tag_ids ?? []));
                $overlap = count(array_intersect(array_map('strval', $meaningfulTagIds), $candidateTagIds));

                return [
                    'id' => (string) $candidate->id,
                    'score' => $overlap,
                ];
            })
                ->sortByDesc('score')
                ->take(12)
                ->pluck('id')
                ->all();

            $tagLinkedIds = $scored;
        }

        $allRelatedIds = array_values(array_unique(array_merge(
            $wikiTargetIds,
            $incomingWikiIds,
            $tagLinkedIds
        )));

        if (empty($allRelatedIds)) {
            $this->linkedNotes()->detach();

            return;
        }

        $this->linkedNotes()->sync($allRelatedIds);
    }

    /**
     * Normalize task checklist items into a consistent array of text + done flags.
     *
     * @return list<array{text: string, done: bool}>
     */
    public function normalizedTasks(): array
    {
        $items = [];
        foreach ((array) ($this->tasks ?? []) as $task) {
            if (is_array($task) && isset($task['text'])) {
                $text = trim((string) $task['text']);
                if ($text !== '') {
                    $items[] = [
                        'text' => $text,
                        'done' => (bool) ($task['done'] ?? false),
                    ];
                }
            } elseif (is_string($task) && trim($task) !== '') {
                $items[] = [
                    'text' => trim($task),
                    'done' => false,
                ];
            }
        }

        return $items;
    }

    /**
     * Retrieve shared tag names between this note and another note for graph tooltips.
     *
     * @param  Collection<int, Tag>  $otherTags
     * @return list<string>
     */
    public function sharedTagNames(Collection $otherTags): array
    {
        $this->loadMissing('tags');
        $mine = $this->tags->pluck('name')->all();
        $theirs = $otherTags->pluck('name')->all();

        return array_values(array_intersect($mine, $theirs));
    }
}
