<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;
use Laravel\Scout\Searchable;

class Note extends Model
{
    use HasFactory, Searchable;

    protected $fillable = [
        'user_id',
        'notebook_id',
        'title',
        'content',
        'summary',
        'ai_ideas',
        'status',
        'is_pinned',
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
        return $this->belongsToMany(Tag::class);
    }

    /**
     * Get the self-referential linked notes.
     *
     * @return BelongsToMany<Note, $this>
     */
    public function linkedNotes(): BelongsToMany
    {
        return $this->belongsToMany(Note::class, 'note_links', 'note_id', 'related_note_id');
    }

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        $this->loadMissing('tags');

        return [
            'id' => (int) $this->id,
            'user_id' => (int) $this->user_id,
            'title' => (string) $this->title,
            'summary' => (string) $this->summary,
            'content' => (string) $this->content,
            'ai_ideas' => (string) $this->ai_ideas,
            'tags' => $this->tags->pluck('name')->implode(' '),
        ];
    }

    /**
     * Synchronize bidirectional note links for notes sharing at least one tag.
     */
    public function syncBidirectionalLinks(): void
    {
        $tagIds = $this->tags()->pluck('tags.id')->all();
        $previousIds = $this->linkedNotes()->pluck('notes.id')->all();

        if (empty($tagIds)) {
            $this->linkedNotes()->detach();
            if (! empty($previousIds)) {
                DB::table('note_links')
                    ->whereIn('note_id', $previousIds)
                    ->where('related_note_id', $this->id)
                    ->delete();
            }

            return;
        }

        $relatedIds = self::query()
            ->where('user_id', $this->user_id)
            ->where('id', '!=', $this->id)
            ->whereHas('tags', fn ($query) => $query->whereIn('tags.id', $tagIds))
            ->pluck('id')
            ->all();

        $this->linkedNotes()->sync($relatedIds);

        $removedIds = array_diff($previousIds, $relatedIds);
        if (! empty($removedIds)) {
            DB::table('note_links')
                ->whereIn('note_id', $removedIds)
                ->where('related_note_id', $this->id)
                ->delete();
        }

        if (empty($relatedIds)) {
            return;
        }

        $existingReciprocalIds = DB::table('note_links')
            ->whereIn('note_id', $relatedIds)
            ->where('related_note_id', $this->id)
            ->pluck('note_id')
            ->all();

        $missingReciprocalIds = array_diff($relatedIds, $existingReciprocalIds);
        if (! empty($missingReciprocalIds)) {
            $rows = array_map(fn ($id) => [
                'note_id' => $id,
                'related_note_id' => $this->id,
            ], $missingReciprocalIds);

            DB::table('note_links')->insert($rows);
        }
    }
}
