@php
    $maxWatches = max(1, (int) ($chartMovies->max('watchlists_count') ?? 1));
    $featuredCount = $movies->where('is_featured', true)->count();

    $userPayloads = $users->mapWithKeys(function ($u) {
        $ratingsByMovie = $u->ratings->keyBy('movie_id');
        $watched = $u->watchlists->filter(fn ($w) => $w->movie)->map(function ($w) use ($ratingsByMovie) {
            $r = $ratingsByMovie->get($w->movie_id);
            return [
                'title' => $w->movie->title,
                'type' => $w->movie->type,
                'poster' => $w->movie->poster,
                'url' => route('movies.show', $w->movie),
                'rating' => $r ? (int) $r->rating : null,
                'watched_at' => $w->created_at?->diffForHumans(),
            ];
        })->values();

        return [
            $u->id => [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'role' => $u->role,
                'is_suspended' => (bool) $u->is_suspended,
                'watches_count' => $watched->count(),
                'ratings_count' => $u->ratings_count,
                'comments_count' => $u->comments_count,
                'suspend_url' => route('admin.users.toggle-suspend', $u),
                'watched' => $watched,
            ],
        ];
    });
@endphp

<x-app-layout title="Admin">
    <section class="container-x pt-10"
             x-data="{
                q: '',
                uq: '',
                activeUser: null,
                usersMap: @js($userPayloads),
                openUser(id) {
                    this.activeUser = this.usersMap[id] ?? null;
                }
             }"
             @keydown.escape.window="activeUser = null">

        <x-section-head eyebrow="Control room" title="Admin dashboard" sub="Monitor watch analytics, curate the front rotating hero, and manage users.">
            <a href="{{ route('admin.movies.create') }}" class="btn-primary">+ Add movie / series</a>
        </x-section-head>

        {{-- Stats --}}
        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-6">
            @foreach([
                ['Total titles', $stats['titles'], 'M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z', 'from-brand/25 text-brand-soft'],
                ['Movies', $stats['movies'], 'M15.75 10.5l4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z', 'from-sky-400/20 text-sky-400'],
                ['Web series', $stats['series'], 'M6 20.25h12m-7.5-3v3m3-3v3m-10.125-3h17.25c.621 0 1.125-.504 1.125-1.125V4.875c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125Z', 'from-violet-400/20 text-violet-400'],
                ['Users', $stats['users'], 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z', 'from-emerald-400/20 text-emerald-400'],
                ['Ratings', $stats['ratings'], 'M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z', 'from-gold/25 text-gold'],
                ['Comments', $stats['comments'], 'M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z', 'from-pink-400/20 text-pink-400'],
            ] as [$label, $val, $path, $grad])
                <div class="glass relative overflow-hidden rounded-3xl bg-gradient-to-br {{ $grad }} to-transparent p-5">
                    <span class="inline-grid h-9 w-9 place-items-center rounded-xl border border-white/10 bg-white/5">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
                    </span>
                    <div class="mt-3 font-display text-4xl font-black text-white">{{ $val }}</div>
                    <div class="text-xs font-semibold uppercase tracking-widest text-zinc-400">{{ $label }}</div>
                </div>
            @endforeach
        </div>

        {{-- Analytics Row: Watch Count Graph + Top 3 Movies --}}
        <div class="mt-8 grid gap-6 lg:grid-cols-[1.45fr_1fr]">
            {{-- Watch Count Graph --}}
            <div class="glass rounded-3xl p-6">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="eyebrow">Engagement</p>
                        <h2 class="text-xl font-bold text-white">Watch Count by Title</h2>
                    </div>
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-zinc-400">Top 10 titles</span>
                </div>

                <div class="space-y-3">
                    @forelse($chartMovies as $cm)
                        @php $pct = $cm->watchlists_count > 0 ? max(6, round(($cm->watchlists_count / $maxWatches) * 100)) : 2; @endphp
                        <div class="group">
                            <div class="mb-1 flex items-center justify-between text-xs">
                                <a href="{{ route('movies.show', $cm) }}" class="truncate font-semibold text-zinc-200 transition group-hover:text-white">
                                    {{ $cm->title }}
                                    <span class="ml-1.5 font-normal text-zinc-500">({{ $cm->type }})</span>
                                </a>
                                <div class="ml-3 flex shrink-0 items-center gap-3">
                                    @if($cm->averageRating() > 0)
                                        <span class="text-gold">★ {{ number_format($cm->averageRating(), 1) }}</span>
                                    @endif
                                    <span class="font-bold text-white">{{ $cm->watchlists_count }} {{ Str::plural('watch', $cm->watchlists_count) }}</span>
                                </div>
                            </div>
                            <div class="h-2.5 w-full overflow-hidden rounded-full bg-white/5">
                                <div class="h-full rounded-full bg-gradient-to-r from-brand to-gold transition-all duration-500"
                                     style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="py-10 text-center text-sm text-zinc-500">No watch data yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- Top 3 Movies --}}
            <div class="glass rounded-3xl p-6">
                <div class="mb-5 flex items-center justify-between">
                    <div>
                        <p class="eyebrow">Leaderboard</p>
                        <h2 class="text-xl font-bold text-white">Top 3 Movies & Series</h2>
                    </div>
                    <span class="rounded-full border border-gold/30 bg-gold/10 px-3 py-1 text-xs font-semibold text-gold">Most watched</span>
                </div>

                <div class="space-y-3">
                    @foreach($topMovies as $idx => $tm)
                        <a href="{{ route('movies.show', $tm) }}" class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[.03] p-3 transition hover:border-white/25 hover:bg-white/[.06]">
                            <div class="grid h-9 w-9 shrink-0 place-items-center rounded-xl font-display text-lg font-black {{ $idx === 0 ? 'bg-gold text-black' : ($idx === 1 ? 'bg-zinc-300 text-black' : 'bg-amber-700 text-white') }}">
                                #{{ $idx + 1 }}
                            </div>
                            <x-poster :movie="$tm" class="w-11 shrink-0 rounded-lg" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold text-white">{{ $tm->title }}</p>
                                <p class="text-xs text-zinc-400">{{ $tm->type }} · {{ $tm->language }}</p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-sm font-bold text-white">{{ $tm->watchlists_count }} watches</p>
                                <p class="text-xs text-gold">{{ $tm->averageRating() > 0 ? '★ ' . number_format($tm->averageRating(), 1) : 'No ratings' }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Content Table + Users Panel --}}
        <div class="mt-8 grid gap-6 xl:grid-cols-[1.7fr_1fr]">
            {{-- Content Table --}}
            <div class="glass overflow-hidden rounded-3xl">
                <div class="flex flex-col gap-3 border-b border-white/10 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-xl font-bold">Manage content</h2>
                        <p class="mt-0.5 text-xs text-zinc-400">
                            Front rotating hero:
                            <span class="font-semibold text-brand-soft">{{ $featuredCount > 0 ? $featuredCount . ' pinned' : 'Auto (latest 5)' }}</span>
                        </p>
                    </div>
                    <input x-model="q" type="search" placeholder="Filter titles…" class="field !w-full !rounded-full sm:!w-64">
                </div>
                <div class="max-h-[46rem] overflow-auto">
                    <table class="w-full min-w-[740px] text-left text-sm">
                        <thead class="sticky top-0 z-10 bg-ink-900/95 text-[11px] uppercase tracking-widest text-zinc-500 backdrop-blur-md">
                            <tr>
                                <th class="px-5 py-3">Title</th>
                                <th class="px-3 py-3">Type</th>
                                <th class="px-3 py-3">Watches</th>
                                <th class="px-3 py-3">Rating</th>
                                <th class="px-3 py-3">Front Hero</th>
                                <th class="px-5 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach($movies as $movie)
                                <tr x-show="'{{ addslashes(Str::lower($movie->title)) }}'.includes(q.toLowerCase())" class="transition hover:bg-white/[.03]">
                                    <td class="px-5 py-3">
                                        <a href="{{ route('movies.show', $movie) }}" class="flex items-center gap-3">
                                            <x-poster :movie="$movie" class="w-10 shrink-0 rounded-md" />
                                            <span class="min-w-0">
                                                <span class="block truncate font-semibold text-white">{{ $movie->title }}</span>
                                                <span class="text-xs text-zinc-500">{{ $movie->language }}{{ $movie->genre_list ? ' · ' . $movie->genre_list[0] : '' }}</span>
                                            </span>
                                        </a>
                                    </td>
                                    <td class="px-3 py-3 text-zinc-300">{{ $movie->type }}</td>
                                    <td class="px-3 py-3 font-semibold text-zinc-200">{{ $movie->watchlists_count }}</td>
                                    <td class="px-3 py-3 text-zinc-300">{{ $movie->averageRating() > 0 ? '★ ' . number_format($movie->averageRating(), 1) : '—' }}</td>
                                    <td class="px-3 py-3">
                                        <form action="{{ route('admin.movies.toggle-featured', $movie) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold transition {{ $movie->is_featured ? 'border-brand/50 bg-brand/20 text-brand-soft hover:bg-brand/30' : 'border-white/10 bg-white/5 text-zinc-400 hover:border-white/25 hover:text-white' }}">
                                                <span class="h-1.5 w-1.5 rounded-full {{ $movie->is_featured ? 'bg-brand-soft' : 'bg-zinc-500' }}"></span>
                                                {{ $movie->is_featured ? 'In Hero' : 'Add Hero' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-5 py-3">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.movies.edit', $movie) }}" class="rounded-full border border-white/10 px-3 py-1.5 text-xs font-semibold text-white hover:bg-white/10">Edit</a>
                                            <form action="{{ route('admin.movies.destroy', $movie) }}" method="POST" onsubmit="return confirm('Delete {{ addslashes($movie->title) }}?')">
                                                @csrf @method('DELETE')
                                                <button class="rounded-full border border-brand/30 px-3 py-1.5 text-xs font-semibold text-brand-soft hover:bg-brand/15">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Registered Users --}}
            <div class="glass self-start overflow-hidden rounded-3xl">
                <div class="flex flex-col gap-3 border-b border-white/10 p-5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold">Registered users</h2>
                        <span class="text-xs text-zinc-400">{{ $users->count() }} total</span>
                    </div>
                    <input x-model="uq" type="search" placeholder="Filter users…" class="field !w-full !rounded-full">
                </div>
                <ul class="max-h-[46rem] divide-y divide-white/5 overflow-y-auto">
                    @foreach($users as $user)
                        <li x-show="'{{ addslashes(Str::lower($user->name . ' ' . $user->email)) }}'.includes(uq.toLowerCase())"
                            class="flex items-center gap-3 px-5 py-3.5 transition hover:bg-white/[.03]">
                            <button type="button" @click="openUser({{ $user->id }})" class="flex min-w-0 flex-1 items-center gap-3 text-left">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full {{ $user->is_suspended ? 'bg-red-500/20 text-red-400' : 'bg-white/10 text-white' }} text-sm font-extrabold">
                                    {{ Str::upper(Str::substr($user->name, 0, 1)) }}
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center gap-2">
                                        <span class="truncate text-sm font-semibold text-white">{{ $user->name }}</span>
                                        @if($user->is_suspended)
                                            <span class="rounded-full bg-red-500/20 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-red-400">Suspended</span>
                                        @endif
                                    </span>
                                    <span class="block truncate text-xs text-zinc-500">{{ $user->email }}</span>
                                    <span class="mt-0.5 block text-[11px] text-zinc-400">{{ $user->watchlists_count }} watched · {{ $user->ratings_count }} rated</span>
                                </span>
                            </button>

                            <div class="flex shrink-0 items-center gap-1.5">
                                <button type="button" @click="openUser({{ $user->id }})"
                                        class="rounded-full border border-white/10 px-2.5 py-1 text-[11px] font-semibold text-zinc-200 hover:bg-white/10">
                                    Details
                                </button>
                                @if(! $user->isAdmin())
                                    <form action="{{ route('admin.users.toggle-suspend', $user) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                                class="rounded-full border px-2.5 py-1 text-[11px] font-semibold transition {{ $user->is_suspended ? 'border-emerald-500/30 text-emerald-400 hover:bg-emerald-500/15' : 'border-red-500/30 text-red-400 hover:bg-red-500/15' }}">
                                            {{ $user->is_suspended ? 'Activate' : 'Suspend' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="rounded-full bg-brand px-2.5 py-1 text-[10px] font-bold tracking-wider text-white">ADMIN</span>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- User Details Modal --}}
        <div x-show="activeUser" x-transition.opacity x-cloak
             class="fixed inset-0 z-[100] flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm"
             @click.self="activeUser = null">
            <div x-show="activeUser" x-transition.scale.95
                 class="glass w-full max-w-2xl overflow-hidden rounded-3xl bg-ink-900/95 shadow-card">
                <div class="flex items-start justify-between border-b border-white/10 p-6">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2.5">
                            <h3 class="truncate text-2xl font-black text-white" x-text="activeUser?.name"></h3>
                            <span x-show="activeUser?.is_suspended" class="rounded-full bg-red-500/20 px-2.5 py-0.5 text-xs font-bold text-red-400">Suspended</span>
                        </div>
                        <p class="mt-0.5 truncate text-sm text-zinc-400" x-text="activeUser?.email"></p>
                        <div class="mt-3 flex flex-wrap gap-2 text-xs">
                            <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-zinc-200"><strong x-text="activeUser?.watches_count"></strong> watched</span>
                            <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-zinc-200"><strong x-text="activeUser?.ratings_count"></strong> rated</span>
                            <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-zinc-200"><strong x-text="activeUser?.comments_count"></strong> comments</span>
                        </div>
                    </div>
                    <button type="button" @click="activeUser = null" class="rounded-full border border-white/10 p-2 text-zinc-400 hover:bg-white/10 hover:text-white" aria-label="Close">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                </div>

                <div class="max-h-[24rem] overflow-y-auto p-6">
                    <p class="label mb-3">Watched Movies & Rating Status</p>
                    <template x-if="activeUser && activeUser.watched.length === 0">
                        <div class="rounded-2xl border border-dashed border-white/15 p-8 text-center text-sm text-zinc-500">
                            This user hasn't watched or saved any titles yet.
                        </div>
                    </template>
                    <div class="space-y-2.5" x-show="activeUser && activeUser.watched.length > 0">
                        <template x-for="item in (activeUser?.watched ?? [])" :key="item.url">
                            <a :href="item.url" class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/[.03] p-3 transition hover:border-white/25 hover:bg-white/[.06]">
                                <img x-show="item.poster" :src="item.poster" alt="" class="h-12 w-9 shrink-0 rounded-md object-cover bg-ink-800">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-white" x-text="item.title"></p>
                                    <p class="text-xs text-zinc-500" x-text="`${item.type} · ${item.watched_at ?? ''}`"></p>
                                </div>
                                <span x-show="item.rating !== null"
                                      class="shrink-0 rounded-full border border-gold/30 bg-gold/10 px-3 py-1 text-xs font-bold text-gold"
                                      x-text="`★ ${item.rating}/5`"></span>
                                <span x-show="item.rating === null"
                                      class="shrink-0 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-zinc-400">
                                    Not rated
                                </span>
                            </a>
                        </template>
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-white/10 bg-black/20 px-6 py-4">
                    <template x-if="activeUser && activeUser.role !== 'admin'">
                        <form :action="activeUser.suspend_url" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="rounded-full border px-4 py-2 text-xs font-semibold transition"
                                    :class="activeUser.is_suspended ? 'border-emerald-500/40 bg-emerald-500/15 text-emerald-300 hover:bg-emerald-500/25' : 'border-red-500/40 bg-red-500/15 text-red-300 hover:bg-red-500/25'"
                                    x-text="activeUser.is_suspended ? 'Reactivate Account' : 'Suspend Account'"></button>
                        </form>
                    </template>
                    <span x-show="activeUser && activeUser.role === 'admin'" class="text-xs text-zinc-500">Admin accounts cannot be suspended.</span>
                    <button type="button" @click="activeUser = null" class="btn-ghost !py-2">Close</button>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
