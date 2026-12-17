@php
    $links = [
        ['Discover', route('home'), request()->routeIs('home', 'dashboard') && ! request()->hasAny(['type', 'language', 'category'])],
        ['Movies', route('home', ['type' => 'Movie']) . '#browse', request('type') === 'Movie'],
        ['Web Series', route('home', ['type' => 'Web Series']) . '#browse', request('type') === 'Web Series'],
    ];
@endphp
<header x-data="{ open: false, scrolled: false }" @scroll.window="scrolled = window.scrollY > 12"
        :class="scrolled ? 'bg-ink-950/80 backdrop-blur-xl border-white/10' : 'bg-gradient-to-b from-ink-950/90 to-transparent border-transparent'"
        class="sticky top-0 z-50 border-b transition-colors duration-300">
    <div class="container-x flex h-16 items-center gap-3 xl:gap-6">
        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5" aria-label="MovieBox home">
            <x-application-logo class="h-9 w-9" />
            <span class="font-display text-xl font-extrabold tracking-tight text-white">Movie<span class="text-brand">Box</span></span>
        </a>

        {{-- Desktop links --}}
        <nav class="hidden items-center gap-0.5 whitespace-nowrap lg:flex xl:gap-1" aria-label="Primary">
            @foreach($links as [$label, $url, $active])
                <a href="{{ $url }}" class="rounded-full px-2.5 py-1.5 text-sm font-medium transition xl:px-3.5 xl:py-2 {{ $active ? 'bg-white/10 text-white' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }}">{{ $label }}</a>
            @endforeach
            <a href="{{ route('movies.random') }}" class="ml-0.5 inline-flex items-center gap-1.5 rounded-full px-2.5 py-1.5 text-sm font-semibold text-brand-soft transition hover:bg-brand/10 xl:ml-1 xl:px-3.5 xl:py-2">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z" stroke-linejoin="round"/></svg>
                Pick for me
            </a>
        </nav>

        <div class="ml-auto flex shrink-0 items-center gap-2">
            {{-- Search trigger --}}
            <button type="button" @click="$dispatch('open-search')"
                    class="glass hidden h-9 w-44 items-center gap-2 rounded-full px-3 text-left text-sm text-zinc-400 transition hover:border-white/25 hover:text-zinc-200 md:flex xl:h-10 xl:w-64 xl:gap-2.5 xl:px-4">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.3-4.3M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <span class="min-w-0 flex-1 truncate">Search movies, series, cast…</span>
                <kbd class="hidden rounded-md border border-white/15 bg-white/5 px-1.5 py-0.5 text-[10px] font-semibold text-zinc-300 xl:inline-block">/</kbd>
            </button>
            <button type="button" @click="$dispatch('open-search')" aria-label="Search"
                    class="glass grid h-9 w-9 place-items-center rounded-full text-zinc-200 md:hidden">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.3-4.3M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </button>

            @auth
                <a href="{{ route('watchlist.index') }}" class="glass hidden h-9 shrink-0 items-center gap-1.5 rounded-full px-3 text-sm font-medium text-zinc-200 transition hover:bg-white/10 sm:inline-flex xl:h-10 xl:gap-2 xl:px-4">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 3h14v18l-7-4-7 4z" stroke-linejoin="round"/></svg>
                    <span>Watchlist</span>
                    @php $wlCount = count(auth()->user()->watchedMovieIds()); @endphp
                    <span data-watchlist-count class="rounded-full bg-brand px-1.5 text-[11px] font-bold text-white {{ $wlCount < 1 ? 'hidden' : '' }}">{{ $wlCount }}</span>
                </a>

                <div class="relative shrink-0" x-data="{ menu: false }" @click.outside="menu = false" @keydown.escape.window="menu = false">
                    <button @click="menu = !menu" class="flex items-center gap-2 rounded-full border border-white/10 bg-white/5 py-1 pl-1 pr-2.5 transition hover:border-white/25" aria-label="Account menu">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand to-gold text-xs font-extrabold text-black xl:h-8 xl:w-8 xl:text-sm">{{ Str::upper(Str::substr(Auth::user()->name, 0, 1)) }}</span>
                        <span class="hidden max-w-[5.5rem] truncate text-sm font-medium text-white sm:block xl:max-w-[7rem]">{{ Auth::user()->name }}</span>
                    </button>
                    <div x-show="menu" x-transition.origin.top.right x-cloak class="glass absolute right-0 mt-3 w-60 overflow-hidden rounded-2xl bg-ink-800/95 p-1.5 shadow-card">
                        <div class="px-3 py-2.5">
                            <p class="truncate text-sm font-semibold text-white">{{ Auth::user()->name }}</p>
                            <p class="truncate text-xs text-zinc-400">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="my-1 h-px bg-white/10"></div>
                        <a href="{{ route('dashboard') }}" class="block rounded-xl px-3 py-2 text-sm text-zinc-200 hover:bg-white/5">My dashboard</a>
                        <a href="{{ route('watchlist.index') }}" class="block rounded-xl px-3 py-2 text-sm text-zinc-200 hover:bg-white/5">Watchlist</a>
                        <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2 text-sm text-zinc-200 hover:bg-white/5">Profile settings</a>
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold text-brand-soft hover:bg-brand/10">Admin panel</a>
                        @endif
                        <div class="my-1 h-px bg-white/10"></div>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button class="block w-full rounded-xl px-3 py-2 text-left text-sm text-zinc-300 hover:bg-white/5">Log out</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="hidden px-3 text-sm font-medium text-zinc-300 transition hover:text-white sm:block">Sign in</a>
                <a href="{{ route('register') }}" class="btn-primary !py-2">Join free</a>
            @endauth

            {{-- Hamburger --}}
            <button @click="open = !open" class="glass grid h-10 w-10 place-items-center rounded-full text-white lg:hidden" aria-label="Menu" :aria-expanded="open">
                <svg x-show="!open" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-show="open" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile drawer --}}
    <div x-show="open" x-transition x-cloak class="border-t border-white/10 bg-ink-950/95 backdrop-blur-xl lg:hidden">
        <nav class="container-x flex flex-col gap-1 py-4">
            @foreach($links as [$label, $url, $active])
                <a href="{{ $url }}" class="rounded-xl px-4 py-3 text-base font-medium {{ $active ? 'bg-white/10 text-white' : 'text-zinc-300' }}">{{ $label }}</a>
            @endforeach
            <a href="{{ route('movies.random') }}" class="inline-flex items-center gap-2 rounded-xl px-4 py-3 text-base font-semibold text-brand-soft">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z" stroke-linejoin="round"/></svg>
                Pick for me
            </a>
            @auth
                <a href="{{ route('watchlist.index') }}" class="rounded-xl px-4 py-3 text-base text-zinc-300">Watchlist</a>
            @endauth
        </nav>
    </div>
</header>
