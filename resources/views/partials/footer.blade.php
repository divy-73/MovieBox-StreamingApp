<footer class="mt-24 border-t border-white/10 bg-ink-900/60">
    <div class="container-x py-14">
        <div class="grid gap-10 md:grid-cols-[1.4fr_1fr_1fr_1fr]">
            <div>
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <x-application-logo class="h-10 w-10" />
                    <span class="font-display text-2xl font-extrabold text-white">Movie<span class="text-brand">Box</span></span>
                </a>
                <p class="mt-4 max-w-xs text-sm leading-relaxed text-zinc-400">Every movie. Every web series. One place to discover, rate, save and talk about what to watch next.</p>
            </div>
            <div>
                <h4 class="mb-4 text-xs font-bold uppercase tracking-[.2em] text-zinc-500">Explore</h4>
                <ul class="space-y-2.5 text-sm text-zinc-300">
                    <li><a class="hover:text-white" href="{{ route('home') }}">Discover</a></li>
                    <li><a class="hover:text-white" href="{{ route('home', ['type' => 'Movie']) }}#browse">Movies</a></li>
                    <li><a class="hover:text-white" href="{{ route('home', ['type' => 'Web Series']) }}#browse">Web Series</a></li>
                    <li><a class="hover:text-white" href="{{ route('movies.random') }}">Pick for me</a></li>
                </ul>
            </div>
            <div>
                <h4 class="mb-4 text-xs font-bold uppercase tracking-[.2em] text-zinc-500">Collections</h4>
                <ul class="space-y-2.5 text-sm text-zinc-300">
                    <li><a class="hover:text-white" href="{{ route('home', ['category' => 'New Uploaded']) }}#browse">New Uploaded</a></li>
                    <li><a class="hover:text-white" href="{{ route('home', ['category' => 'Upcoming']) }}#browse">Upcoming</a></li>
                    <li><a class="hover:text-white" href="{{ route('home', ['category' => 'Best of All Time']) }}#browse">Best of All Time</a></li>
                </ul>
            </div>
            <div>
                <h4 class="mb-4 text-xs font-bold uppercase tracking-[.2em] text-zinc-500">Account</h4>
                <ul class="space-y-2.5 text-sm text-zinc-300">
                    @auth
                        <li><a class="hover:text-white" href="{{ route('watchlist.index') }}">Watchlist</a></li>
                        <li><a class="hover:text-white" href="{{ route('profile.edit') }}">Profile</a></li>
                    @else
                        <li><a class="hover:text-white" href="{{ route('login') }}">Sign in</a></li>
                        <li><a class="hover:text-white" href="{{ route('register') }}">Create account</a></li>
                    @endauth
                </ul>
            </div>
        </div>
        <div class="mt-12 flex flex-col items-start justify-between gap-3 border-t border-white/10 pt-6 text-xs text-zinc-500 sm:flex-row sm:items-center">
            <p>© {{ date('Y') }} MovieBox. Posters and titles belong to their respective owners.</p>
            <p>Tip: press <kbd class="rounded border border-white/15 px-1.5 py-0.5 text-zinc-300">/</kbd> anywhere to search.</p>
        </div>
    </div>
</footer>
