<x-layouts.gallery :title="$album->title">
    <main class="mx-auto max-w-7xl px-1.5 pb-24 sm:px-6">
        <header class="max-w-2xl px-3.5 pb-8 pt-10 sm:px-2 sm:pb-12 sm:pt-16">
            <a href="{{ route('spaces.show', $space) }}" class="text-sm text-muted hover:text-ink">‹ {{ $space->name }}</a>
            <p class="date-stamp mt-6 text-lg">'{{ $album->taken_on->format('y m d') }}</p>
            <h1 class="mt-1 text-4xl font-extrabold tracking-tight text-balance sm:text-5xl">{{ $album->title }}</h1>
            @if ($album->description)
                <p class="mt-4 text-lg leading-relaxed text-muted">{{ $album->description }}</p>
            @endif
            <p class="mt-4 text-sm text-muted">{{ trans_choice(':count item|:count items', $album->photos->count()) }}. Tap one to view it full size and save it.</p>
        </header>

        @if ($album->photos->isEmpty())
            <p class="px-3.5 text-lg text-muted sm:px-2">Nothing uploaded yet.</p>
        @else
            <ul class="columns-2 gap-1.5 sm:columns-3 sm:gap-2 lg:columns-4">
                @foreach ($album->photos as $photo)
                    <li class="mb-1.5 break-inside-avoid sm:mb-2">
                        <button type="button" data-open="{{ $loop->index }}" class="relative block w-full overflow-hidden bg-line" aria-label="Open {{ $photo->isVideo() ? 'video' : 'photo' }} {{ $loop->iteration }}">
                            @if ($photo->isVideo())
                                <video src="{{ $photo->url('original') }}#t=0.1" preload="metadata" muted playsinline class="block w-full"></video>
                                <span class="absolute inset-0 grid place-items-center">
                                    <span class="grid size-12 place-items-center rounded-full bg-black/55 text-white backdrop-blur">
                                        <svg class="ml-0.5 size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l10.5-6.5z"/></svg>
                                    </span>
                                </span>
                            @else
                                <img src="{{ $photo->url('thumb') }}" alt="" loading="lazy" decoding="async" class="block w-full">
                            @endif
                        </button>
                    </li>
                @endforeach
            </ul>
        @endif
    </main>

    <script type="application/json" id="album-items">
        {!! $album->photos->map(fn ($photo) => [
            'video' => $photo->isVideo(),
            'src' => $photo->url($photo->isVideo() ? 'original' : 'web'),
            'download' => $photo->downloadUrl(),
            'name' => $photo->original_name,
            'mime' => $photo->mime_type,
        ])->toJson(JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
    </script>

    <dialog id="lightbox" aria-label="Photo viewer" class="m-0 h-dvh max-h-none w-screen max-w-none bg-black text-white backdrop:bg-black">
        <div class="flex h-full flex-col">
            <div class="flex items-center justify-between px-4 pb-2 pt-[max(0.75rem,env(safe-area-inset-top))]">
                <span data-counter class="text-sm text-white/60 tabular-nums"></span>
                <button type="button" data-close class="grid size-11 place-items-center rounded-full hover:bg-white/10" aria-label="Close">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            </div>

            <div class="relative min-h-0 flex-1">
                <div data-stage class="grid size-full place-items-center [&>*]:max-h-full [&>*]:max-w-full [&>*]:object-contain"></div>
                <button type="button" data-prev class="absolute left-2 top-1/2 hidden size-12 -translate-y-1/2 place-items-center rounded-full bg-white/10 hover:bg-white/20 sm:grid" aria-label="Previous">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg>
                </button>
                <button type="button" data-next class="absolute right-2 top-1/2 hidden size-12 -translate-y-1/2 place-items-center rounded-full bg-white/10 hover:bg-white/20 sm:grid" aria-label="Next">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
                </button>
            </div>

            <div class="flex justify-center px-4 pt-3 pb-[max(1rem,env(safe-area-inset-bottom))]">
                <a data-save download class="inline-flex min-w-40 items-center justify-center gap-2 rounded-full bg-white px-6 py-3 font-medium text-black hover:bg-white/85">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 4v11m0 0-4.5-4.5M12 15l4.5-4.5M5 19.5h14"/></svg>
                    <span data-save-label>Save</span>
                </a>
            </div>
        </div>
    </dialog>
</x-layouts.gallery>
