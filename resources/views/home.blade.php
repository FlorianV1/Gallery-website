<x-layouts.gallery>
    <main class="mx-auto flex min-h-dvh max-w-xl flex-col justify-center px-6 py-16">
        <p class="date-stamp text-lg">'{{ now()->format('y m d') }}</p>
        <h1 class="mt-3 text-5xl font-extrabold tracking-tight sm:text-6xl">Flashback</h1>
        <p class="mt-5 max-w-md text-lg leading-relaxed text-muted">
            Photos from the days out, kept in one place for the people who were there.
            Got a link from a friend? Open it to see the album.
        </p>
        <div class="mt-10 flex flex-wrap gap-3">
            <a href="{{ filament()->getLoginUrl() }}" class="rounded-full bg-ink px-5 py-2.5 font-medium text-white hover:bg-ink/85">Sign in</a>
            <a href="{{ filament()->getRegistrationUrl() }}" class="rounded-full px-5 py-2.5 font-medium ring-1 ring-line hover:bg-white">Start your own space</a>
        </div>
    </main>
</x-layouts.gallery>
