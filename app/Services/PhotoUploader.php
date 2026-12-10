<?php

namespace App\Services;

use App\Models\Album;
use App\Models\Photo;
use Illuminate\Support\Facades\Storage;
use Imagick;
use Throwable;

class PhotoUploader
{
    /** @var array<string, int> longest side in pixels per variant */
    private const SIZES = ['thumb' => 800, 'web' => 2048];

    /**
     * Turn files already stored on the local disk into photos of the album.
     *
     * @param  array<string, string>  $files  stored path => original file name
     */
    public function attach(Album $album, array $files): void
    {
        $disk = Storage::disk('local');
        $order = (int) $album->photos()->max('sort_order');

        foreach ($files as $tempPath => $originalName) {
            $path = "albums/{$album->id}/".basename($tempPath);
            $disk->move($tempPath, $path);

            $photo = $album->photos()->create([
                'path' => $path,
                'original_name' => $originalName,
                'mime_type' => $disk->mimeType($path) ?: 'application/octet-stream',
                'sort_order' => ++$order,
            ]);

            if (! $photo->isVideo()) {
                $this->makeVariants($photo);
            }
        }
    }

    public function makeVariants(Photo $photo): void
    {
        $disk = Storage::disk('local');

        try {
            foreach (self::SIZES as $variant => $size) {
                $image = new Imagick($disk->path($photo->path));
                $image->autoOrient();
                if (max($image->getImageWidth(), $image->getImageHeight()) > $size) {
                    $image->thumbnailImage($size, $size, true);
                }
                $image->stripImage();
                $image->setImageFormat('jpeg');
                $image->setImageCompressionQuality(85);

                $disk->put($photo->variantPath($variant), $image->getImageBlob());
                $image->clear();
            }
        } catch (Throwable $e) {
            // The original is still served when a variant is missing, so a format Imagick can't read only costs speed.
            report($e);
        }
    }
}
