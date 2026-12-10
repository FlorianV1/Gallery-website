<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaController extends Controller
{
    /**
     * Serve a photo inline. BinaryFileResponse supports range requests, which iOS needs to play video.
     */
    public function show(Request $request, Photo $photo, string $variant): BinaryFileResponse
    {
        $path = $this->authorizedPath($request, $photo, $variant);

        return response()->file($path, ['Cache-Control' => 'private, max-age=2592000']);
    }

    public function download(Request $request, Photo $photo): BinaryFileResponse
    {
        $path = $this->authorizedPath($request, $photo, 'original');

        return response()->download($path, $photo->original_name, [
            'Content-Type' => $photo->mime_type,
            'Cache-Control' => 'private, no-store',
        ]);
    }

    private function authorizedPath(Request $request, Photo $photo, string $variant): string
    {
        abort_unless($photo->album->isUnlockedFor($request), 403);

        $disk = Storage::disk('local');
        $path = $photo->pathFor($variant);
        abort_unless($disk->exists($path), 404);

        return $disk->path($path);
    }
}
