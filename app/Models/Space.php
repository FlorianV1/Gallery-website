<?php

namespace App\Models;

use Database\Factories\SpaceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug'])]
class Space extends Model
{
    /** @use HasFactory<SpaceFactory> */
    use HasFactory;

    /** @var list<string> first URL segments the app or its packages already use */
    public const RESERVED_SLUGS = ['admin', 'join', 'media', 'livewire', 'filament', 'storage', 'up', 'login', 'register', 'build', 'css', 'js', 'fonts', 'vendor'];

    /**
     * Regex (without delimiters) a slug must match: lowercase, and never starting with a reserved segment.
     */
    public static function slugPattern(): string
    {
        return '(?!(?:'.implode('|', self::RESERVED_SLUGS).')(?:$|-))[a-z0-9-]+';
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function albums(): HasMany
    {
        return $this->hasMany(Album::class)->orderBy('sort_order')->orderByDesc('taken_on');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
}
