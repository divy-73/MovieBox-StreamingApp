<x-app-layout title="My watchlist">
    <section class="container-x pt-10">
        <x-section-head eyebrow="Saved for later" title="My watchlist" :sub="$watchlists->count() . ' ' . Str::plural('title', $watchlists->count()) . ' saved'">
            <a href="{{ route('movies.random') }}" class="btn-ghost">
                <svg class="h-4 w-4 text-brand-soft" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z" stroke-linejoin="round"/></svg>
                Pick one for me
            </a>
        </x-section-head>

        @if($watchlists->isEmpty())
            <div class="glass rounded-[2rem] px-6 py-24 text-center">
                <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl border border-white/10 bg-white/5 text-zinc-400">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z"/></svg>
                </div>
                <h2 class="mt-4 text-3xl font-black">Your watchlist is empty</h2>
                <p class="mx-auto mt-2 max-w-sm text-zinc-400">Tap the bookmark on any poster to save it here for movie night.</p>
                <a href="{{ route('home') }}" class="btn-primary mt-7">Browse the library</a>
            </div>
        @else
            <div class="grid grid-cols-2 gap-x-4 gap-y-9 sm:grid-cols-3 sm:gap-x-6 md:grid-cols-4 xl:grid-cols-6">
                @foreach($watchlists->filter(fn ($w) => $w->movie) as $watchlist)
                    <x-movie-card :movie="$watchlist->movie" />
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
