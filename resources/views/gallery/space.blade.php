<x-layouts.gallery :title="$space->name">
    <main class="mx-auto max-w-6xl px-5 pb-24 pt-12 sm:px-8 sm:pt-20">
        <header class="max-w-2xl">
            <h1 class="text-4xl font-extrabold tracking-tight text-balance sm:text-6xl">{{ $space->name }}</h1>
            <p class="mt-3 text-muted">{{ trans_choice(':count album|:count albums', $albums->count()) }}</p>
        </header>

        @if ($albums->isEmpty())
            <p class="mt-16 text-lg text-muted">No albums here yet. Once someone uploads a day out, it shows up here.</p>
        @else
            <ul class="mt-12 grid grid-cols-2 gap-x-4 gap-y-8 sm:mt-16 sm:gap-x-8 sm:gap-y-12 lg:grid-cols-3">
                @foreach ($albums as $album)
                    @php($isOpen = in_array($album->id, $unlocked, true))
                    <li>
                        <a href="{{ route('albums.show', [$space, $album]) }}" class="group block">
                            <div class="print">
                                <div class="relative aspect-[4/5] overflow-hidden bg-ink/90">
                                    @if ($isOpen && $cover = $album->cover())
                                        <img src="{{ $cover->url('thumb') }}" alt="" loading="lazy" class="size-full object-cover">
                                    @elseif (! $isOpen)
                                        <div class="flex size-full flex-col items-center justify-center gap-2 bg-[repeating-linear-gradient(135deg,#1d2026_0_10px,#22252c_10px_20px)] text-white/70">
                                            <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="4.5" y="10.5" width="15" height="10" rx="2"/><path d="M8 10.5V7a4 4 0 0 1 8 0v3.5"/></svg>
                                            <span class="text-sm">Needs a code</span>
                                        </div>
                                    @endif
                                    <time datetime="{{ $album->taken_on->toDateString() }}" class="date-stamp absolute bottom-2.5 right-3 text-sm sm:text-base">'{{ $album->taken_on->format('y m d') }}</time>
                                </div>
                            </div>
                            <h2 class="mt-4 text-lg font-bold leading-snug group-hover:underline sm:text-xl">{{ $album->title }}</h2>
                            <p class="mt-0.5 text-sm text-muted">{{ $album->taken_on->translatedFormat('j F Y') }}, {{ trans_choice(':count item|:count items', $album->photos_count) }}</p>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </main>
</x-layouts.gallery>
