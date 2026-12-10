<?php

use App\Http\Controllers\GalleryController;
use App\Http\Controllers\MediaController;
use App\Models\Space;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/join/{token}', [GalleryController::class, 'join'])->name('albums.join');

Route::get('/media/{photo}/download', [MediaController::class, 'download'])->name('media.download');
Route::get('/media/{photo}/{variant}', [MediaController::class, 'show'])
    ->whereIn('variant', ['thumb', 'web', 'original'])
    ->name('media.show');

// Spaces live at the root (gallery.example.com/my-space), so a slug may not start with a segment the app uses (Livewire mounts at livewire-<hash>).
Route::pattern('space', Space::slugPattern());
Route::pattern('album', '[0-9]+');

Route::scopeBindings()->group(function (): void {
    Route::get('/{space}', [GalleryController::class, 'space'])->name('spaces.show');
    Route::get('/{space}/{album}', [GalleryController::class, 'album'])->name('albums.show');
    Route::post('/{space}/{album}/unlock', [GalleryController::class, 'unlock'])
        ->middleware('throttle:10,1')
        ->name('albums.unlock');
});
