@php
    $url = fn ($k, $v = null) => request()->fullUrlWithQuery([$k => $v, 'page' => null]) . '#browse';
    $nextUp = $upcoming->first(fn ($m) => $m->release_date && $m->release_date->copy()->endOfDay()->isFuture()) ?? $upcoming->first();
@endphp

@unless($isFiltered)
{{-- ============================ HERO ============================ --}}
@if(($showHero ?? true) && $hero->isNotEmpty())
<section x-data="hero({{ $hero->count() }})"
         class="relative {{ $heroClass ?? '-mt-16' }} overflow-hidden" aria-roledescription="carousel" aria-label="Featured titles">
    <div class="grid">
        @foreach($hero as $n => $m)
            <article x-show="i === {{ $n }}" @if($n) x-cloak @endif
                     x-transition:enter="transition duration-700" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                     x-transition:leave="transition duration-500 absolute inset-x-0" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                     class="relative col-start-1 row-start-1 min-h-[680px] lg:min-h-[740px]">
                {{-- blurred backdrop built from the poster --}}
                <div class="absolute inset-0 overflow-hidden">
                    <img src="{{ $m->poster }}" alt="" class="h-full w-full scale-125 object-cover opacity-50 blur-3xl saturate-150">
                    <div class="absolute inset-0 bg-gradient-to-r from-ink-950 via-ink-950/70 to-ink-950/10"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-transparent to-ink-950/60"></div>
                </div>

                <div class="container-x relative grid min-h-[680px] items-center gap-10 pb-28 pt-32 lg:min-h-[740px] lg:grid-cols-[1.15fr_.85fr]">
                    <div class="animate-fade-up">
                        <div class="mb-5 flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-brand px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-white">{{ $m->category }}</span>
                            <span class="chip !py-1">{{ $m->type }}</span>
                            <span class="chip !py-1">{{ $m->language }}</span>
                        </div>
                        <h1 class="max-w-3xl text-5xl font-black leading-[.95] sm:text-6xl lg:text-7xl">{{ $m->title }}</h1>

                        <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-zinc-300">
                            @if($m->averageRating() > 0)
                                <span class="inline-flex items-center gap-1.5 font-bold text-white"><svg class="h-4 w-4 text-gold" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.5 6 .8-4.4 4.2 1.1 6-5.3-2.9-5.3 2.9 1.1-6L1.4 7.8l6-.8z"/></svg>{{ number_format($m->averageRating(), 1) }}/5</span>
                            @endif
                            <x-verdict :movie="$m" />
                            @if($m->year)<span>{{ $m->year }}</span>@endif
                            @foreach(array_slice($m->genre_list, 0, 3) as $g)<span class="text-zinc-400">• {{ $g }}</span>@endforeach
                        </div>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-zinc-300 line-clamp-3">{{ $m->blurb }}</p>
                        @if($m->cast_list)
                            <p class="mt-3 text-sm text-zinc-400"><span class="text-zinc-500">Starring</span> {{ implode(', ', array_slice($m->cast_list, 0, 3)) }}</p>
                        @endif

                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            <a href="{{ route('movies.show', $m) }}#player" class="btn-primary !px-7 !py-3.5 text-base">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg> Watch now
                            </a>
                            <a href="{{ route('movies.show', $m) }}" class="btn-ghost !px-6 !py-3.5 text-base">More info</a>
                            <x-watch-button :movie="$m" variant="button" />
                        </div>
                    </div>

                    {{-- floating poster --}}
                    <div class="relative mx-auto hidden w-full max-w-[340px] lg:block">
                        <div class="absolute -inset-10 rounded-full bg-brand/25 blur-3xl"></div>
                        <a href="{{ route('movies.show', $m) }}" class="group relative block animate-float">
                            <x-poster :movie="$m" class="poster-sheen rotate-3 rounded-3xl shadow-[0_40px_80px_-20px_rgba(0,0,0,.9)] ring-1 ring-white/20 transition duration-500 group-hover:rotate-0" />
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    {{-- slide controls --}}
    @if($hero->count() > 1)
        <div class="container-x pointer-events-none absolute inset-x-0 bottom-8 flex items-center justify-between">
            <div class="pointer-events-auto flex items-center gap-2">
                @foreach($hero as $n => $m)
                    <button @click="go({{ $n }})" :aria-label="'Slide {{ $n + 1 }}'"
                            :class="i === {{ $n }} ? 'w-10 bg-brand' : 'w-2.5 bg-white/30 hover:bg-white/60'"
                            class="h-2.5 rounded-full transition-all duration-300"></button>
                @endforeach
            </div>
            <p class="hidden text-xs font-semibold tracking-widest text-zinc-400 sm:block">
                <span class="text-white" x-text="String(i + 1).padStart(2, '0')"></span> / {{ str_pad($hero->count(), 2, '0', STR_PAD_LEFT) }}
            </p>
        </div>
    @endif
</section>
@endif

{{-- ============================ QUICK CHIPS ============================ --}}
<section class="container-x -mt-2 pb-6" aria-label="Quick filters">
    <div class="rail !snap-none items-center !gap-2.5 !py-2">
        <span class="mr-1 shrink-0 text-xs font-bold uppercase tracking-[.2em] text-zinc-500">Jump to</span>
        <a href="{{ route('movies.random') }}" class="chip !border-brand/50 !bg-brand/15 !text-white">
            <svg class="h-3.5 w-3.5 text-brand-soft" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z" stroke-linejoin="round"/></svg>
            Pick for me
        </a>
        @foreach($types as $t)
            <a href="{{ $url('type', $t) }}" class="chip">
                @if($t === 'Web Series')
                    <svg class="h-3.5 w-3.5 text-zinc-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12m-7.5-3v3m3-3v3m-10.125-3h17.25c.621 0 1.125-.504 1.125-1.125V4.875c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125Z"/></svg>
                    Web Series
                @else
                    <svg class="h-3.5 w-3.5 text-zinc-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h1.5C5.496 19.5 6 18.996 6 18.375m-3.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-1.5A1.125 1.125 0 0 1 18 18.375M20.625 4.5H3.375m17.25 0c.621 0 1.125.504 1.125 1.125M20.625 4.5h-1.5C18.504 4.5 18 5.004 18 5.625m3.75 0v1.5c0 .621-.504 1.125-1.125 1.125M3.375 4.5c-.621 0-1.125.504-1.125 1.125M3.375 4.5h1.5C5.496 4.5 6 5.004 6 5.625"/></svg>
                    {{ $t }}s
                @endif
            </a>
        @endforeach
        @foreach($languages as $l)
            <a href="{{ $url('language', $l) }}" class="chip">
                <svg class="h-3.5 w-3.5 text-zinc-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418"/></svg>
                {{ $l }}
            </a>
        @endforeach
        @foreach($genres->take(8) as $g => $c)<a href="{{ $url('genre', $g) }}" class="chip">{{ $g }}</a>@endforeach
    </div>
</section>

{{-- ============================ TRENDING / NEW ============================ --}}
@if($newUploaded->isNotEmpty())
<section class="container-x pt-10" x-data="rail()">
    <x-section-head eyebrow="Fresh on MovieBox" title="New uploaded" sub="The latest titles our team added — ranked by newest first.">
        <button @click="by(-1)" :disabled="atStart" class="glass grid h-10 w-10 place-items-center rounded-full transition hover:bg-white/10 disabled:opacity-30" aria-label="Scroll left">←</button>
        <button @click="by(1)" :disabled="atEnd" class="glass grid h-10 w-10 place-items-center rounded-full transition hover:bg-white/10 disabled:opacity-30" aria-label="Scroll right">→</button>
    </x-section-head>

    <div x-ref="track" @scroll.passive="sync()" class="rail -mx-4 px-4 sm:-mx-6 sm:px-6 lg:mx-0 lg:px-0">
        @foreach($newUploaded as $n => $m)
            <div class="relative flex w-[230px] shrink-0 snap-start items-end sm:w-[270px]">
                <span class="rank-num pointer-events-none -mr-5 mb-6 text-[110px] sm:-mr-6 sm:text-[140px]" aria-hidden="true">{{ $n + 1 }}</span>
                <div class="relative z-10 w-[150px] shrink-0 sm:w-[180px]"><x-movie-card :movie="$m" /></div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- ============================ COMING SOON ============================ --}}
@if($nextUp)
<section class="container-x pt-14">
    <x-section-head eyebrow="Mark your calendar" title="Coming soon" sub="Upcoming movies and series with live release countdowns." />

    <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-ink-900">
        @if($nextUp->poster)
            <img src="{{ $nextUp->poster }}" alt="" class="absolute inset-0 h-full w-full scale-110 object-cover opacity-30 blur-2xl">
        @else
            <div class="absolute inset-0 opacity-50" style="background: radial-gradient(80% 100% at 10% 0%, hsl({{ $nextUp->hue }} 70% 35% / .6), transparent 70%)"></div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-r from-ink-950/95 via-ink-950/70 to-ink-950/30"></div>

        <div class="relative grid gap-8 p-6 sm:p-10 lg:grid-cols-[1.1fr_.9fr] lg:gap-14">
            {{-- featured upcoming --}}
            <div class="flex flex-col justify-between gap-8">
                <div>
                    <p class="eyebrow mb-3">{{ $nextUp->release_date && $nextUp->release_date->copy()->endOfDay()->isFuture() ? 'Next release' : 'Spotlight' }}</p>
                    <h3 class="text-4xl font-black leading-none sm:text-5xl">{{ $nextUp->title }}</h3>
                    <p class="mt-3 text-sm text-zinc-300">
                        {{ collect([$nextUp->type, $nextUp->language, implode(' / ', array_slice($nextUp->genre_list, 0, 2))])->filter()->implode(' · ') }}
                    </p>
                    @if($nextUp->cast_list)<p class="mt-1 text-sm text-zinc-400">Starring {{ implode(', ', array_slice($nextUp->cast_list, 0, 3)) }}</p>@endif
                </div>

                @if($nextUp->release_date && $nextUp->release_date->copy()->endOfDay()->isFuture())
                    <div x-data="countdown('{{ $nextUp->release_date->toDateString() }}T00:00:00')">
                        <p class="mb-3 text-xs font-semibold uppercase tracking-[.2em] text-zinc-400">Arrives {{ $nextUp->release_date->format('d M Y') }}</p>
                        <div class="flex gap-3">
                            @foreach(['d' => 'Days', 'h' => 'Hours', 'm' => 'Mins', 's' => 'Secs'] as $k => $label)
                                <div class="glass min-w-[72px] rounded-2xl px-4 py-3 text-center sm:min-w-[88px]">
                                    <div class="font-display text-3xl font-black tabular-nums text-white sm:text-4xl" x-text="{{ $k }}">00</div>
                                    <div class="mt-1 text-[10px] font-semibold uppercase tracking-widest text-zinc-400">{{ $label }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @elseif($nextUp->release_date)
                    <p class="inline-flex w-fit items-center gap-2 rounded-full border border-emerald-400/30 bg-emerald-400/10 px-4 py-2 text-sm font-semibold text-emerald-300">● Released {{ $nextUp->release_date->format('d M Y') }}</p>
                @endif

                <div class="flex gap-3">
                    <a href="{{ route('movies.show', $nextUp) }}" class="btn-primary">Details &amp; trailer</a>
                    <x-watch-button :movie="$nextUp" variant="button" />
                </div>
            </div>

            {{-- list --}}
            <ol class="space-y-2.5">
                @foreach($upcoming->take(6) as $n => $m)
                    @php $future = $m->release_date && $m->release_date->copy()->endOfDay()->isFuture(); @endphp
                    <li>
                        <a href="{{ route('movies.show', $m) }}" class="glass group flex items-center gap-4 rounded-2xl p-3 transition hover:border-white/25 hover:bg-white/10">
                            <span class="w-7 text-center font-display text-lg font-black text-zinc-500 group-hover:text-brand-soft">{{ str_pad($n + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <x-poster :movie="$m" class="w-12 shrink-0 rounded-lg" />
                            <span class="min-w-0 flex-1">
                                <span class="block truncate font-display text-[15px] font-bold text-white">{{ $m->title }}</span>
                                <span class="block truncate text-xs text-zinc-400">{{ $m->type }} · {{ $m->language }}{{ $m->genre_list ? ' · ' . $m->genre_list[0] : '' }}</span>
                            </span>
                            @if($m->release_date)
                                <span class="shrink-0 rounded-full px-3 py-1 text-[11px] font-bold {{ $future ? 'bg-brand/15 text-brand-soft' : 'bg-white/10 text-zinc-300' }}">
                                    {{ $future ? $m->release_date->format('d M') : 'Out now' }}
                                </span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>
@endif

{{-- ============================ ABSOLUTE CINEMA ============================ --}}
@if($bestOfAllTime->isNotEmpty())
<section class="container-x pt-16">
    <x-section-head eyebrow="Hall of fame" title="Absolute cinema" sub="The best of all time, picked by our editors and ranked by viewer ratings." />
    <div class="grid gap-6 lg:grid-cols-[.8fr_1.2fr]">
        @php $top = $bestOfAllTime->first(); @endphp
        <a href="{{ route('movies.show', $top) }}" class="group relative block min-h-[420px] overflow-hidden rounded-[2rem] border border-white/10">
            <div class="absolute inset-0 transition duration-700 group-hover:scale-105"><x-poster :movie="$top" ratio="h-full w-full" /></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 p-7">
                <span class="rank-num text-8xl" aria-hidden="true">01</span>
                <h3 class="mt-1 text-3xl font-black">{{ $top->title }}</h3>
                <p class="mt-1 text-sm text-zinc-300">{{ collect([$top->type, $top->language, $top->genre_list[0] ?? null])->filter()->implode(' · ') }}</p>
                <div class="mt-3 flex items-center gap-2"><x-verdict :movie="$top" /><x-rating-badge :movie="$top" /></div>
            </div>
        </a>

        <ol class="grid content-start gap-2.5 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
            @foreach($bestOfAllTime->slice(1, 8)->values() as $n => $m)
                <li>
                    <a href="{{ route('movies.show', $m) }}" class="glass group flex items-center gap-4 rounded-2xl p-3 transition hover:border-white/25 hover:bg-white/10">
                        <span class="rank-num w-10 text-center text-4xl" aria-hidden="true">{{ $n + 2 }}</span>
                        <x-poster :movie="$m" class="w-14 shrink-0 rounded-lg" />
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-display text-[15px] font-bold text-white group-hover:text-brand-soft">{{ $m->title }}</span>
                            <span class="block truncate text-xs text-zinc-400">{{ collect([$m->type, $m->language, $m->genre_list[0] ?? null])->filter()->implode(' · ') }}</span>
                            <span class="mt-1.5 flex items-center gap-2"><x-verdict :movie="$m" /><x-rating-badge :movie="$m" class="!bg-white/10" /></span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ol>
    </div>
</section>
@endif
@endunless

{{-- ============================ BROWSE ALL ============================ --}}
<section id="browse" class="container-x scroll-mt-24 pt-16">
    <x-section-head :eyebrow="$isFiltered ? 'Results' : 'The full library'" :title="$isFiltered ? 'Showing ' . $movies->total() . ' title' . ($movies->total() === 1 ? '' : 's') : 'Browse everything'"
                    :sub="$isFiltered ? null : $stats['titles'] . ' titles · ' . $stats['movies'] . ' movies · ' . $stats['series'] . ' web series'">
        @if($isFiltered)<a href="{{ route(request()->routeIs('dashboard') ? 'dashboard' : 'home') }}" class="btn-ghost !py-2">✕ Clear all</a>@endif
    </x-section-head>

    <div class="glass mb-8 space-y-4 rounded-3xl p-4 sm:p-5">
        <form method="GET" action="{{ url()->current() }}#browse" class="flex flex-col gap-3 sm:flex-row">
            @foreach(['type', 'language', 'category', 'genre'] as $k)
                @if(request($k))<input type="hidden" name="{{ $k }}" value="{{ request($k) }}">@endif
            @endforeach
            <div class="relative flex-1">
                <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.3-4.3M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input name="search" value="{{ request('search') }}" placeholder="Filter by title, cast or genre…" class="field !rounded-full !pl-11">
            </div>
            <select name="sort" onchange="this.form.submit()" class="field !w-auto !rounded-full !pr-10">
                @foreach(['latest' => 'Newest added', 'release' => 'Release date', 'rating' => 'Top rated', 'title' => 'A → Z'] as $k => $label)
                    <option value="{{ $k }}" @selected($sort === $k)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn-primary">Search</button>
        </form>

        <div class="space-y-3">
            @foreach([
                'Type' => ['type', $types],
                'Language' => ['language', $languages],
                'Collection' => ['category', $categories],
            ] as $label => [$key, $values])
                <div class="flex items-center gap-3">
                    <span class="w-24 shrink-0 text-[11px] font-bold uppercase tracking-[.18em] text-zinc-500">{{ $label }}</span>
                    <div class="rail !snap-none !gap-2 !pb-0">
                        <a href="{{ $url($key) }}" class="chip {{ request($key) ? '' : 'chip-active' }}">All</a>
                        @foreach($values as $v)
                            <a href="{{ $url($key, $v) }}" class="chip {{ request($key) === $v ? 'chip-active' : '' }}">{{ $v }}</a>
                        @endforeach
                    </div>
                </div>
            @endforeach
            <div class="flex items-center gap-3">
                <span class="w-24 shrink-0 text-[11px] font-bold uppercase tracking-[.18em] text-zinc-500">Genre</span>
                <div class="rail !snap-none !gap-2 !pb-0">
                    <a href="{{ $url('genre') }}" class="chip {{ request('genre') ? '' : 'chip-active' }}">All</a>
                    @foreach($genres as $g => $c)
                        <a href="{{ $url('genre', $g) }}" class="chip {{ request('genre') === $g ? 'chip-active' : '' }}">{{ $g }} <span class="text-[11px] text-zinc-500">{{ $c }}</span></a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @if($movies->isEmpty())
        <div class="glass rounded-3xl px-6 py-20 text-center">
            <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl border border-white/10 bg-white/5 text-zinc-400">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
            </div>
            <h3 class="mt-4 text-2xl font-bold">Nothing matches those filters</h3>
            <p class="mt-2 text-zinc-400">Try removing a filter or searching for something else.</p>
            <a href="{{ route('home') }}" class="btn-primary mt-6">Reset filters</a>
        </div>
    @else
        <div class="grid grid-cols-2 gap-x-4 gap-y-9 sm:grid-cols-3 sm:gap-x-6 md:grid-cols-4 xl:grid-cols-5">
            @foreach($movies as $m)
                <div class="animate-fade-up" style="animation-delay: {{ min($loop->index, 10) * 40 }}ms"><x-movie-card :movie="$m" /></div>
            @endforeach
        </div>
        <div class="mt-12">{{ $movies->links() }}</div>
    @endif
</section>

{{-- ============================ CTA ============================ --}}
<section class="container-x pt-20">
    <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-gradient-to-br from-brand/25 via-ink-900 to-ink-900 p-8 text-center sm:p-14">
        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-brand/30 blur-3xl"></div>
        <p class="eyebrow relative">Decision fatigue?</p>
        <h2 class="relative mx-auto mt-3 max-w-2xl text-3xl font-black sm:text-5xl">Can’t decide? We’ll decide.</h2>
        <p class="relative mx-auto mt-4 max-w-lg text-zinc-300">One tap and MovieBox picks something from the library for tonight. No scrolling, no arguing.</p>
        <div class="relative mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('movies.random') }}" class="btn-primary !px-8 !py-3.5 text-base">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z" stroke-linejoin="round"/></svg>
                Pick for me
            </a>
            <button type="button" @click="$dispatch('open-search')" class="btn-ghost !px-8 !py-3.5 text-base">Search the library</button>
        </div>
    </div>
</section>
