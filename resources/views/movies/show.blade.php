<x-app-layout :title="$movie->title">
@php $avg = $movie->averageRating(); $total = $movie->ratingsTotal(); @endphp

{{-- ============ Header / backdrop ============ --}}
<section class="relative -mt-16 overflow-hidden">
    <div class="absolute inset-0">
        @if($movie->poster)
            <img src="{{ $movie->poster }}" alt="" class="h-full w-full scale-125 object-cover opacity-40 blur-3xl saturate-150">
        @else
            <div class="h-full w-full" style="background: radial-gradient(90% 90% at 15% 0%, hsl({{ $movie->hue }} 70% 35% / .55), transparent 70%)"></div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-b from-ink-950/50 via-ink-950/70 to-ink-950"></div>
    </div>

    <div class="container-x relative grid gap-10 pb-14 pt-28 md:grid-cols-[300px_1fr] lg:grid-cols-[360px_1fr] lg:gap-16">
        <div class="mx-auto w-full max-w-[300px] md:mx-0 lg:max-w-[360px]">
            <x-poster :movie="$movie" class="rounded-3xl shadow-[0_40px_80px_-20px_rgba(0,0,0,.95)] ring-1 ring-white/15" />
        </div>

        <div class="animate-fade-up">
            <nav class="mb-5 flex items-center gap-2 text-xs text-zinc-400" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white">Discover</a><span>/</span>
                <a href="{{ route('home', ['category' => $movie->category]) }}#browse" class="hover:text-white">{{ $movie->category }}</a>
            </nav>

            <div class="mb-4 flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-brand px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-white">{{ $movie->category }}</span>
                <span class="chip !py-1">{{ $movie->type }}</span>
                <span class="chip !py-1">{{ $movie->language }}</span>
                @if($movie->release_date)<span class="chip !py-1">{{ $movie->release_date->format('d M Y') }}</span>@endif
            </div>

            <h1 class="text-4xl font-black leading-[.98] sm:text-6xl">{{ $movie->title }}</h1>

            <div class="mt-5 flex flex-wrap items-center gap-4">
                @if($avg > 0)
                    <div class="flex items-center gap-2">
                        <span class="font-display text-4xl font-black text-white">{{ number_format($avg, 1) }}</span>
                        <div>
                            <div class="flex text-gold">@for($i = 1; $i <= 5; $i++)<svg class="h-4 w-4 {{ $i <= round($avg) ? '' : 'opacity-25' }}" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.5 6 .8-4.4 4.2 1.1 6-5.3-2.9-5.3 2.9 1.1-6L1.4 7.8l6-.8z"/></svg>@endfor</div>
                            <p class="text-xs text-zinc-400">{{ $total }} {{ Str::plural('rating', $total) }}</p>
                        </div>
                    </div>
                    <x-verdict :movie="$movie" size="lg" />
                @else
                    <span class="chip">★ Not rated yet — be the first</span>
                @endif
            </div>

            @if($movie->genre_list)
                <div class="mt-5 flex flex-wrap gap-2">
                    @foreach($movie->genre_list as $g)<a href="{{ route('home', ['genre' => $g]) }}#browse" class="chip">{{ $g }}</a>@endforeach
                </div>
            @endif

            <p class="mt-6 max-w-2xl text-lg leading-relaxed text-zinc-300">{{ $movie->blurb }}</p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="#player" @click.prevent="document.getElementById('player')?.scrollIntoView({ behavior: 'smooth' })" class="btn-primary !px-8 !py-3.5 text-base"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg> Watch now</a>
                <x-watch-button :movie="$movie" variant="button" class="[&_.btn-ghost]:!py-3.5 [&_.btn-primary]:!py-3.5" />
                <a href="{{ route('movies.random') }}" class="btn-ghost !py-3.5">
                    <svg class="h-4 w-4 text-brand-soft" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z" stroke-linejoin="round"/></svg>
                    Surprise me
                </a>
            </div>

            <dl class="mt-10 grid max-w-2xl grid-cols-2 gap-x-8 gap-y-5 border-t border-white/10 pt-6 sm:grid-cols-3">
                <div><dt class="label">Type</dt><dd class="text-white">{{ $movie->type }}</dd></div>
                <div><dt class="label">Language</dt><dd class="text-white">{{ $movie->language }}</dd></div>
                <div><dt class="label">Released</dt><dd class="text-white">{{ $movie->release_date?->format('d M Y') ?? 'TBA' }}</dd></div>
                <div class="col-span-2 sm:col-span-3">
                    <dt class="label">Cast</dt>
                    <dd class="flex flex-wrap gap-2">
                        @forelse($movie->cast_list as $c)
                            <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 py-1 pl-1 pr-3 text-sm text-white">
                                <span class="grid h-6 w-6 place-items-center rounded-full bg-gradient-to-br from-brand/80 to-gold/80 text-[11px] font-extrabold text-black">{{ Str::upper(Str::substr($c, 0, 1)) }}</span>{{ $c }}
                            </span>
                        @empty<span class="text-zinc-500">Not listed</span>@endforelse
                    </dd>
                </div>
            </dl>
        </div>
    </div>
</section>

<div class="container-x space-y-16 pb-4">
    {{-- ============ Player ============ --}}
    <section id="player" class="scroll-mt-24">
        <x-section-head eyebrow="Now playing" title="Watch {{ $movie->title }}" />
        <div class="relative aspect-video overflow-hidden rounded-[2rem] border border-white/10 bg-black shadow-card"
             x-data="{ play: false }">
            @if($movie->embed_url)
                <template x-if="play">
                    <iframe class="absolute inset-0 h-full w-full" src="{{ $movie->embed_url }}?autoplay=1&rel=0" title="{{ $movie->title }} video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </template>
                <button x-show="!play" @click="play = true" class="group absolute inset-0 grid place-items-center" aria-label="Play video">
                    <div class="absolute inset-0 opacity-60 blur-sm transition group-hover:opacity-80"><x-poster :movie="$movie" ratio="h-full w-full" /></div>
                    @if($movie->youtube_id)
                        <img src="https://img.youtube.com/vi/{{ $movie->youtube_id }}/maxresdefault.jpg" alt="" class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-black/40"></div>
                    <span class="relative grid h-24 w-24 place-items-center rounded-full bg-gradient-to-br from-brand to-brand-soft text-white shadow-glow transition duration-300 group-hover:scale-110">
                        <svg class="ml-1 h-10 w-10" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                    </span>
                    <span class="absolute bottom-6 left-6 text-left"><span class="block text-xs font-semibold uppercase tracking-[.2em] text-zinc-300">Trailer / video</span><span class="font-display text-xl font-bold text-white">{{ $movie->title }}</span></span>
                </button>
            @else
                <div class="absolute inset-0 grid place-items-center p-8 text-center" style="background: radial-gradient(80% 80% at 50% 0%, hsl({{ $movie->hue }} 60% 25% / .6), transparent 70%)">
                    <div>
                        <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl border border-white/10 bg-white/5 text-zinc-400">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h1.5C5.496 19.5 6 18.996 6 18.375m-3.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-1.5A1.125 1.125 0 0 1 18 18.375M20.625 4.5H3.375m17.25 0c.621 0 1.125.504 1.125 1.125M20.625 4.5h-1.5C18.504 4.5 18 5.004 18 5.625m3.75 0v1.5c0 .621-.504 1.125-1.125 1.125M3.375 4.5c-.621 0-1.125.504-1.125 1.125M3.375 4.5h1.5C5.496 4.5 6 5.004 6 5.625m-3.75 0v1.5c0 .621.504 1.125 1.125 1.125m0 0h1.5m-1.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m1.5-3.75C5.496 8.25 6 7.746 6 7.125v-1.5M4.875 8.25C5.496 8.25 6 8.754 6 9.375v1.5m0-5.25v5.25m0-5.25C6 5.004 6.504 4.5 7.125 4.5h9.75c.621 0 1.125.504 1.125 1.125m1.125 2.625h1.5m-1.5 0A1.125 1.125 0 0 1 18 7.125v-1.5m1.125 2.625c-.621 0-1.125.504-1.125 1.125v1.5m2.625-2.625c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125M18 5.625v5.25M7.125 12h9.75m-9.75 0A1.125 1.125 0 0 1 6 10.875M7.125 12C6.504 12 6 12.504 6 13.125m0-2.25C6 11.496 5.496 12 4.875 12M18 10.875c0 .621-.504 1.125-1.125 1.125M18 10.875c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125m-12 5.25v-5.25m0 5.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125m-12 0v-1.5c0-.621-.504-1.125-1.125-1.125M18 18.375v-5.25m0 5.25v-1.5c0-.621.504-1.125 1.125-1.125M18 13.125v1.5c0 .621.504 1.125 1.125 1.125M18 13.125c0-.621.504-1.125 1.125-1.125M6 13.125v1.5c0 .621-.504 1.125-1.125 1.125M6 13.125C6 12.504 5.496 12 4.875 12m-1.5 0h1.5m-1.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125M19.125 12h1.5m0 0c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h1.5m14.25 0h1.5"/></svg>
                        </div>
                        <h3 class="mt-4 text-2xl font-bold">Video not available yet</h3>
                        <p class="mx-auto mt-2 max-w-md text-sm text-zinc-400">We haven’t attached a trailer or stream for this title. Add it to your watchlist and we’ll keep it ready for you.</p>
                    </div>
                </div>
            @endif
        </div>
    </section>

    @php
        $initialComments = $movie->comments->map(fn ($c) => [
            'id' => $c->id,
            'user_name' => $c->user->name,
            'user_initial' => Str::upper(Str::substr($c->user->name, 0, 1)),
            'content' => $c->content,
            'created_at' => $c->created_at?->diffForHumans() ?? 'Just now',
        ])->values();
    @endphp
    <div class="grid gap-12 lg:grid-cols-[1.1fr_.9fr] lg:items-stretch"
         @watchlist-toggled.window="if ($event.detail.movieId === {{ $movie->id }}) watchesCount = Math.max(0, watchesCount + ($event.detail.on ? 1 : -1))"
         x-data="{
            comments: @js($initialComments),
            commentsCount: {{ $movie->comments->count() }},
            newComment: '',
            commentBusy: false,
            commentError: '',
            commentSaved: false,

            rating: {{ $userRating->rating ?? 0 }},
            hasRated: {{ $userRating ? 'true' : 'false' }},
            hover: 0,
            labels: ['', 'Snoozefest', 'Popcorn Flick', 'Decent watch', 'Worth the Hype', 'Absolute Cinema'],
            ratingBusy: false,
            ratingSaved: false,

            avgRating: {{ round((float) $movie->averageRating(), 1) }},
            ratingsCount: {{ (int) $movie->ratingsTotal() }},
            watchesCount: {{ (int) ($movie->watchlists_count ?? 0) }},
            breakdown: @js($ratingBreakdown),

            async submitComment() {
                const text = this.newComment.trim();
                if (!text || this.commentBusy) return;
                this.commentBusy = true;
                this.commentError = '';
                this.commentSaved = false;
                try {
                    const res = await fetch('{{ route('comments.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                        },
                        body: JSON.stringify({ movie_id: {{ $movie->id }}, content: text })
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        this.commentError = data.errors?.content?.[0] || data.message || 'Could not post comment.';
                        return;
                    }
                    this.comments.unshift(data.comment);
                    this.commentsCount = data.comments_count;
                    this.newComment = '';
                    this.commentSaved = true;
                    setTimeout(() => this.commentSaved = false, 2500);
                } catch {
                    this.commentError = 'Network error while posting comment.';
                } finally {
                    this.commentBusy = false;
                }
            },

            async submitRating() {
                if (!this.rating || this.ratingBusy) return;
                this.ratingBusy = true;
                this.ratingSaved = false;
                try {
                    const res = await fetch('{{ route('ratings.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                        },
                        body: JSON.stringify({ movie_id: {{ $movie->id }}, rating: this.rating })
                    });
                    const data = await res.json();
                    if (res.ok) {
                        this.hasRated = true;
                        this.avgRating = data.average_rating;
                        this.ratingsCount = data.ratings_count;
                        this.breakdown = data.breakdown;
                        this.ratingSaved = true;
                        setTimeout(() => this.ratingSaved = false, 2500);
                    }
                } finally {
                    this.ratingBusy = false;
                }
            },

            starPct(star) {
                if (!this.ratingsCount) return 0;
                return Math.round(((this.breakdown[star] || 0) / this.ratingsCount) * 100);
            }
         }">
        {{-- ============ Comments ============ --}}
        <section class="flex flex-col">
            <div class="mb-6 flex items-end justify-between gap-4">
                <div>
                    <p class="eyebrow mb-2">Community</p>
                    <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Comments (<span x-text="commentsCount"></span>)</h2>
                </div>
            </div>
            @auth
                <form @submit.prevent="submitComment" class="glass mb-5 rounded-3xl p-5">
                    <div class="flex gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand to-gold font-extrabold text-black">{{ Str::upper(Str::substr(Auth::user()->name, 0, 1)) }}</span>
                        <textarea x-model="newComment" rows="4" required maxlength="1000" class="field !bg-ink-900" placeholder="Share your thoughts — no spoilers please…"></textarea>
                    </div>
                    <p x-show="commentError" x-text="commentError" class="mt-2 text-sm text-brand-soft"></p>
                    <div class="mt-3 flex items-center justify-end gap-3">
                        <span x-show="commentSaved" x-transition class="text-xs font-semibold text-emerald-400">Comment posted!</span>
                        <button type="submit" class="btn-primary !py-2 disabled:opacity-50" :disabled="commentBusy || !newComment.trim()" x-text="commentBusy ? 'Posting…' : 'Post comment'"></button>
                    </div>
                </form>
            @else
                <div class="glass mb-5 flex flex-wrap items-center justify-between gap-3 rounded-3xl p-5">
                    <p class="text-sm text-zinc-300">Sign in to rate this title and join the conversation.</p>
                    <a href="{{ route('login') }}" class="btn-primary">Sign in</a>
                </div>
            @endauth

            <div class="max-h-[15rem] space-y-3 overflow-y-auto pr-2 lg:h-0 lg:max-h-none lg:min-h-[14rem] lg:flex-1">
                <template x-if="comments.length === 0">
                    <div class="rounded-3xl border border-dashed border-white/15 p-10 text-center text-zinc-400">No comments yet. Be the first to comment!</div>
                </template>
                <template x-for="comment in comments" :key="comment.id">
                    <div class="glass flex gap-4 rounded-3xl p-5">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-white/10 font-extrabold text-white" x-text="comment.user_initial"></span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-baseline gap-x-3">
                                <span class="font-semibold text-white" x-text="comment.user_name"></span>
                                <span class="text-xs text-zinc-500" x-text="comment.created_at"></span>
                            </div>
                            <p class="mt-1 break-words text-zinc-300" x-text="comment.content"></p>
                        </div>
                    </div>
                </template>
            </div>
        </section>

        {{-- ============ Rate + Performance Graph ============ --}}
        <aside class="flex flex-col gap-4">
            <div>
                <x-section-head eyebrow="Your verdict" title="Rate this {{ Str::lower($movie->type) }}" />
                @auth
                    <form @submit.prevent="submitRating" class="glass rounded-3xl p-5">
                        <div class="flex items-center gap-1.5" @mouseleave="hover = 0">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" @click="rating = {{ $i }}" @mouseenter="hover = {{ $i }}" aria-label="{{ $i }} stars" class="transition hover:scale-125">
                                    <svg class="h-8 w-8 transition" :class="(hover || rating) >= {{ $i }} ? 'text-gold drop-shadow-[0_0_10px_rgba(246,189,65,.5)]' : 'text-white/15'" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.5 6 .8-4.4 4.2 1.1 6-5.3-2.9-5.3 2.9 1.1-6L1.4 7.8l6-.8z"/></svg>
                                </button>
                            @endfor
                        </div>
                        <div class="mt-2.5 flex items-center justify-between gap-2">
                            <p class="h-6 font-display text-base font-bold text-white" x-text="labels[hover || rating] || 'Tap a star'"></p>
                            <span x-show="ratingSaved" x-transition class="text-xs font-semibold text-emerald-400">Saved!</span>
                        </div>
                        <button type="submit" class="btn-primary mt-3 w-full !py-2 disabled:opacity-40" :disabled="!rating || ratingBusy" x-text="ratingBusy ? 'Saving…' : (hasRated ? 'Update my rating' : 'Submit rating')"></button>
                    </form>
                @else
                    <div class="glass rounded-3xl p-5 text-center">
                        <p class="text-sm text-zinc-300">Sign in to rate this title.</p>
                        <a href="{{ route('login') }}" class="btn-primary mt-3">Sign in</a>
                    </div>
                @endauth
            </div>

            {{-- Movie Performance Graph --}}
            <div class="glass flex flex-1 flex-col justify-between rounded-3xl p-5">
                <div class="mb-3 flex items-center justify-between gap-2">
                    <div>
                        <p class="eyebrow">Analytics</p>
                        <h3 class="text-lg font-bold text-white">Movie Performance</h3>
                    </div>
                    <div class="text-right">
                        <span class="font-display text-2xl font-black text-white" x-text="avgRating > 0 ? avgRating.toFixed(1) : '—'"></span>
                        <span class="text-xs text-zinc-400">/ 5</span>
                    </div>
                </div>

                <div class="space-y-1.5">
                    @foreach([5, 4, 3, 2, 1] as $star)
                        <div class="flex items-center gap-3 text-xs">
                            <span class="w-8 shrink-0 font-semibold text-zinc-300">{{ $star }} ★</span>
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-white/5">
                                <div class="h-full rounded-full bg-gradient-to-r from-brand to-gold transition-all duration-500"
                                     :style="`width: ${starPct({{ $star }})}%`"></div>
                            </div>
                            <span class="w-8 shrink-0 text-right font-medium text-zinc-400" x-text="breakdown[{{ $star }}] ?? 0"></span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 grid grid-cols-3 gap-2 border-t border-white/10 pt-3 text-center">
                    <div class="rounded-2xl bg-white/[.03] px-2 py-2">
                        <p class="font-display text-base font-extrabold text-white" x-text="ratingsCount"></p>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-zinc-500">Ratings</p>
                    </div>
                    <div class="rounded-2xl bg-white/[.03] px-2 py-2">
                        <p class="font-display text-base font-extrabold text-white" x-text="watchesCount"></p>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-zinc-500">Watches</p>
                    </div>
                    <div class="rounded-2xl bg-white/[.03] px-2 py-2">
                        <p class="font-display text-base font-extrabold text-white" x-text="commentsCount"></p>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-zinc-500">Comments</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    {{-- ============ Related ============ --}}
    @if($related->isNotEmpty())
        <section>
            <x-section-head eyebrow="Keep watching" title="More like this" />
            <div class="grid grid-cols-2 gap-x-4 gap-y-9 sm:grid-cols-3 sm:gap-x-6 lg:grid-cols-6">
                @foreach($related as $m)<x-movie-card :movie="$m" />@endforeach
            </div>
        </section>
    @endif
</div>
</x-app-layout>
