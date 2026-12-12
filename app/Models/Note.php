<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Laravel\Scout\Searchable;
use MongoDB\Laravel\Eloquent\Model;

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
        'tag_ids',
        'linked_note_ids',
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
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        $this->loadMissing('tags');

        return [
            'id' => (string) $this->id,
            'user_id' => (string) $this->user_id,
            'title' => (string) $this->title,
            'summary' => (string) $this->summary,
            'content' => (string) $this->content,
            'ai_ideas' => (string) $this->ai_ideas,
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
     * Synchronize bidirectional note links for notes sharing at least one tag.
     */
    public function syncBidirectionalLinks(): void
    {
        $tagIds = array_values(array_filter((array) ($this->tag_ids ?? [])));

        if (empty($tagIds)) {
            $this->linkedNotes()->detach();

            return;
        }

        $relatedIds = self::query()
            ->where('user_id', $this->user_id)
            ->where('id', '!=', $this->id)
            ->whereIn('tag_ids', $tagIds)
            ->pluck('id')
            ->all();

        $this->linkedNotes()->sync($relatedIds);
    }
}
