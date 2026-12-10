<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Space;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function space(Request $request, Space $space): View
    {
        $albums = $space->albums()
            ->withCount('photos')
            ->with(['coverPhoto', 'photos' => fn ($query) => $query->where('mime_type', 'like', 'image/%')->limit(1)])
            ->get();

        return view('gallery.space', [
            'space' => $space,
            'albums' => $albums,
            'unlocked' => $albums->filter->isUnlockedFor($request)->pluck('id')->all(),
        ]);
    }

    public function album(Request $request, Space $space, Album $album): View
    {
        if (! $album->isUnlockedFor($request)) {
            return view('gallery.unlock', ['space' => $space, 'album' => $album]);
        }

        return view('gallery.album', [
            'space' => $space,
            'album' => $album->load('photos'),
        ]);
    }

    public function unlock(Request $request, Space $space, Album $album): RedirectResponse
    {
        $code = $request->validate(['code' => ['required', 'string', 'max:100']])['code'];

        if (! $album->checkCode($code)) {
            return back()->withErrors(['code' => 'That code doesn\'t open this album.'])->onlyInput('code');
        }

        $album->unlockFor($request);

        return to_route('albums.show', [$space, $album]);
    }

    public function join(Request $request, string $token): RedirectResponse
    {
        $album = Album::with('space')->where('share_token', $token)->firstOrFail();
        $album->unlockFor($request);

        return to_route('albums.show', [$album->space, $album]);
    }
}
