<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use MongoDB\Laravel\Eloquent\Model;

class NoteRevision extends Model
{
    protected $fillable = [
        'note_id',
        'user_id',
        'title',
        'content',
        'summary',
        'ai_ideas',
        'tasks',
        'tags',
        'reason',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tasks' => 'array',
            'tags' => 'array',
        ];
    }

    /**
     * Get the note this revision belongs to.
     *
     * @return BelongsTo<Note, $this>
     */
    public function note(): BelongsTo
    {
        return $this->belongsTo(Note::class)->withTrashed();
    }

    /**
     * Get the user who owns this revision.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
