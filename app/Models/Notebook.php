<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Notebook extends Model
{
    use HasFactory;

    /**
     * Supported notebook color palette with Tailwind badge and graph hex values.
     *
     * @var array<string, array{label: string, hex: string, badge: string}>
     */
    public const COLORS = [
        'indigo' => [
            'label' => 'Indigo',
            'hex' => '#6366f1',
            'badge' => 'bg-indigo-50 text-indigo-700 border-indigo-200 dark:bg-indigo-950/60 dark:text-indigo-300 dark:border-indigo-800',
        ],
        'emerald' => [
            'label' => 'Emerald',
            'hex' => '#10b981',
            'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
        ],
        'amber' => [
            'label' => 'Amber',
            'hex' => '#f59e0b',
            'badge' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800',
        ],
        'rose' => [
            'label' => 'Rose',
            'hex' => '#f43f5e',
            'badge' => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800',
        ],
        'sky' => [
            'label' => 'Sky',
            'hex' => '#0ea5e9',
            'badge' => 'bg-sky-50 text-sky-700 border-sky-200 dark:bg-sky-950/60 dark:text-sky-300 dark:border-sky-800',
        ],
        'violet' => [
            'label' => 'Violet',
            'hex' => '#8b5cf6',
            'badge' => 'bg-violet-50 text-violet-700 border-violet-200 dark:bg-violet-950/60 dark:text-violet-300 dark:border-violet-800',
        ],
    ];

    /**
     * Supported notebook icon options.
     *
     * @var array<string, string>
     */
    public const ICONS = [
        'folder' => '📁',
        'briefcase' => '💼',
        'book' => '📖',
        'code' => '💻',
        'sparkles' => '✨',
        'gamepad' => '🎮',
        'heart' => '❤️',
        'lightbulb' => '💡',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'color',
        'icon',
    ];

    /**
     * Get the user that owns the notebook.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the notes inside the notebook.
     *
     * @return HasMany<Note, $this>
     */
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    /**
     * Resolve the display emoji for the notebook icon.
     */
    public function iconEmoji(): string
    {
        return self::ICONS[$this->icon] ?? self::ICONS['folder'];
    }

    /**
     * Resolve the hex color used in the knowledge graph.
     */
    public function hexColor(): string
    {
        return self::COLORS[$this->color]['hex'] ?? self::COLORS['indigo']['hex'];
    }

    /**
     * Resolve the Tailwind badge classes for the notebook color.
     */
    public function badgeClasses(): string
    {
        return self::COLORS[$this->color]['badge'] ?? self::COLORS['indigo']['badge'];
    }
}
