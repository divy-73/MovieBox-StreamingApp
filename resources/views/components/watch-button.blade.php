@props(['movie', 'variant' => 'icon'])
@php
    $on = auth()->check() && in_array($movie->id, auth()->user()->watchedMovieIds());
@endphp
@auth
    <form action="{{ route('watchlist.toggle') }}" method="POST"
          x-data="{
              on: {{ $on ? 'true' : 'false' }},
              busy: false,
              async toggle() {
                  if (this.busy) return;
                  this.busy = true;
                  try {
                      const res = await fetch('{{ route('watchlist.toggle') }}', {
                          method: 'POST',
                          headers: {
                              'Content-Type': 'application/json',
                              'Accept': 'application/json',
                              'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                          },
                          body: JSON.stringify({ movie_id: {{ $movie->id }} })
                      });
                      const data = await res.json();
                      if (res.ok) {
                          this.on = data.in_watchlist;
                          const badge = document.querySelector('[data-watchlist-count]');
                          if (badge) {
                              badge.textContent = data.count;
                              badge.classList.toggle('hidden', data.count < 1);
                          }
                          window.dispatchEvent(new CustomEvent('watchlist-toggled', {
                              detail: { movieId: {{ $movie->id }}, on: this.on }
                          }));
                      }
                  } finally {
                      this.busy = false;
                  }
              }
          }"
          @submit.prevent="toggle()"
          {{ $attributes }}>
        @csrf
        <input type="hidden" name="movie_id" value="{{ $movie->id }}">
        @if($variant === 'icon')
            <button type="submit" :disabled="busy"
                    :title="on ? 'Remove from watchlist' : 'Add to watchlist'"
                    aria-label="Toggle watchlist"
                    :class="on ? 'border-brand bg-brand text-white' : 'border-white/20 bg-black/55 text-white hover:bg-black/80'"
                    class="grid h-9 w-9 place-items-center rounded-full border backdrop-blur transition hover:scale-110">
                <svg class="h-4 w-4" viewBox="0 0 24 24" :fill="on ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2"><path d="M5 3h14v18l-7-4-7 4z" stroke-linejoin="round"/></svg>
            </button>
        @else
            <button type="submit" :disabled="busy" :class="on ? 'btn-primary' : 'btn-ghost'">
                <svg class="h-4 w-4" viewBox="0 0 24 24" :fill="on ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2"><path d="M5 3h14v18l-7-4-7 4z" stroke-linejoin="round"/></svg>
                <span x-text="on ? 'In your watchlist' : 'Add to watchlist'"></span>
            </button>
        @endif
    </form>
@else
    @if($variant === 'icon')
        <a href="{{ route('login') }}" title="Sign in to save" aria-label="Sign in to save" {{ $attributes->merge(['class' => 'grid h-9 w-9 place-items-center rounded-full border border-white/20 bg-black/55 text-white backdrop-blur transition hover:scale-110 hover:bg-black/80']) }}>
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 3h14v18l-7-4-7 4z" stroke-linejoin="round"/></svg>
        </a>
    @else
        <a href="{{ route('login') }}" class="btn-ghost">Sign in to save</a>
    @endif
@endauth
