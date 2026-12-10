<?php

namespace App\Models;

use Database\Factories\PhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['album_id', 'path', 'original_name', 'mime_type', 'sort_order'])]
class Photo extends Model
{
    /** @use HasFactory<PhotoFactory> */
    use HasFactory;

    public const VARIANTS = ['thumb', 'web'];

    protected static function booted(): void
    {
        static::deleted(function (Photo $photo): void {
            Storage::disk('local')->delete([
                $photo->path,
                ...array_map($photo->variantPath(...), self::VARIANTS),
            ]);
        });
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    public function isVideo(): bool
    {
        return str_starts_with($this->mime_type, 'video/');
    }

    public function variantPath(string $variant): string
    {
        return dirname($this->path)."/{$variant}/".pathinfo($this->path, PATHINFO_FILENAME).'.jpg';
    }

    /**
     * Path of the stored file for a variant, falling back to the original when the variant is missing.
     */
    public function pathFor(string $variant): string
    {
        $path = in_array($variant, self::VARIANTS, true) ? $this->variantPath($variant) : $this->path;

        return Storage::disk('local')->exists($path) ? $path : $this->path;
    }

    public function url(string $variant = 'web'): string
    {
        return route('media.show', ['photo' => $this, 'variant' => $variant]);
    }

    public function downloadUrl(): string
    {
        return route('media.download', $this);
    }
}
