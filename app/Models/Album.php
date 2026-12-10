<?php

namespace App\Models;

use Database\Factories\AlbumFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['space_id', 'title', 'description', 'taken_on', 'is_public', 'access_code', 'cover_photo_id', 'sort_order'])]
class Album extends Model
{
    /** @use HasFactory<AlbumFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'taken_on' => 'date',
            'is_public' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Album $album): void {
            $album->share_token ??= Str::random(32);
        });

        static::deleted(function (Album $album): void {
            Storage::disk('local')->deleteDirectory("albums/{$album->id}");
        });
    }

    public function space(): BelongsTo
    {
        return $this->belongsTo(Space::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class)->orderBy('sort_order')->orderBy('id');
    }

    public function coverPhoto(): BelongsTo
    {
        return $this->belongsTo(Photo::class, 'cover_photo_id');
    }

    /**
     * The cover photo, or the first image when none was picked.
     */
    public function cover(): ?Photo
    {
        return $this->coverPhoto ?? $this->photos->first(fn (Photo $photo): bool => ! $photo->isVideo());
    }

    public function isUnlockedFor(Request $request): bool
    {
        return $this->is_public
            || in_array($this->id, $request->session()->get('unlocked_albums', []), true)
            || ($request->user()?->spaces()->whereKey($this->space_id)->exists() ?? false);
    }

    public function unlockFor(Request $request): void
    {
        $request->session()->push('unlocked_albums', $this->id);
    }

    public function checkCode(string $code): bool
    {
        return filled($this->access_code)
            && hash_equals(mb_strtolower($this->access_code), mb_strtolower(trim($code)));
    }

    public function regenerateShareToken(): void
    {
        $this->forceFill(['share_token' => Str::random(32)])->save();
    }
}
