@props(['movie'])
@php $saved = auth()->check() && in_array($movie->id, auth()->user()->watchedMovieIds()); @endphp
<article class="group relative">
    <a href="{{ route('movies.show', $movie) }}" class="block focus:outline-none">
        <div class="relative overflow-hidden rounded-2xl shadow-card ring-1 ring-white/10 transition duration-300 group-hover:-translate-y-1.5 group-hover:shadow-glow group-hover:ring-brand/60 group-focus-visible:ring-2 group-focus-visible:ring-brand">
            <x-poster :movie="$movie" class="poster-sheen" />

            {{-- top-left: type, top-right: rating --}}
            <div class="absolute inset-x-2.5 top-2.5 flex items-start justify-between">
                <span class="rounded-full bg-black/70 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-white backdrop-blur">{{ $movie->type === 'Web Series' ? 'Series' : 'Movie' }}</span>
                @if($movie->averageRating() > 0)
                    <x-rating-badge :movie="$movie" />
                @elseif($movie->category === 'New Uploaded')
                    <span class="rounded-full bg-brand px-2 py-1 text-[10px] font-extrabold uppercase tracking-wider text-white">New</span>
                @endif
            </div>

            {{-- hover overlay --}}
            <div class="absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-black/95 via-black/50 to-transparent p-3.5 opacity-0 transition duration-300 group-hover:opacity-100 group-focus-visible:opacity-100">
                <span class="mb-2 inline-flex w-fit items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-xs font-bold text-black">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg> Watch now
                </span>
                <p class="line-clamp-3 text-xs leading-relaxed text-zinc-300">{{ $movie->blurb }}</p>
            </div>
        </div>

        <div class="mt-3 px-0.5">
            <h3 class="truncate font-display text-[15px] font-bold text-white transition group-hover:text-brand-soft">{{ $movie->title }}</h3>
            <p class="mt-0.5 truncate text-xs text-zinc-400">
                {{ collect([$movie->year, $movie->language, $movie->genre_list[0] ?? null])->filter()->implode(' · ') }}
            </p>
        </div>
    </a>

    {{-- watchlist (outside the link so it never navigates) --}}
    <x-watch-button :movie="$movie" class="absolute right-2.5 top-11 z-10 transition focus-within:opacity-100 {{ $saved ? 'opacity-100' : 'sm:opacity-0 sm:group-hover:opacity-100' }}" />
</article>
