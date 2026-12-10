<x-layouts.gallery :title="$album->title">
    <main class="mx-auto flex min-h-dvh max-w-sm flex-col justify-center px-6 py-16">
        <a href="{{ route('spaces.show', $space) }}" class="text-sm text-muted hover:text-ink">‹ {{ $space->name }}</a>
        <h1 class="mt-6 text-3xl font-extrabold tracking-tight text-balance">{{ $album->title }}</h1>
        <p class="mt-2 text-muted">This album is locked. Type the code you got with the link.</p>

        <form method="POST" action="{{ route('albums.unlock', [$space, $album]) }}" class="mt-8">
            @csrf
            <label for="code" class="text-sm font-medium">Access code</label>
            <input id="code" name="code" value="{{ old('code') }}" required autofocus autocomplete="off" autocapitalize="none" spellcheck="false"
                   @error('code') aria-invalid="true" aria-describedby="code-error" @enderror
                   class="mt-1.5 block w-full rounded-xl border-0 bg-white px-4 py-3 text-lg ring-1 ring-line focus:outline-none focus:ring-2 focus:ring-ink">
            @error('code')
                <p id="code-error" class="mt-2 text-sm text-red-700">{{ $message }}</p>
            @enderror
            <button class="mt-4 w-full rounded-xl bg-ink px-4 py-3 font-medium text-white hover:bg-ink/85">Open album</button>
        </form>
    </main>
</x-layouts.gallery>
