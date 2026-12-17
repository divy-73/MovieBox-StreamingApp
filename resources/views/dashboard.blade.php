<x-app-layout title="Dashboard">
    <section class="container-x pt-8">
        <div class="glass relative overflow-hidden rounded-[2rem] p-6 sm:p-9">
            <div class="absolute -right-16 -top-24 h-64 w-64 rounded-full bg-brand/25 blur-3xl"></div>
            <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="eyebrow mb-2">Your dashboard</p>
                    <h1 class="text-3xl font-black sm:text-5xl">Welcome back, {{ Str::before(Auth::user()->name, ' ') }}</h1>
                    <p class="mt-2 text-zinc-400">{{ $myList->count() ? 'You have ' . $myList->count() . ' title' . ($myList->count() === 1 ? '' : 's') . ' waiting in your watchlist.' : 'Your watchlist is empty — save a few titles to get started.' }}</p>
                </div>
                <div class="grid grid-cols-3 gap-3 text-center">
                    @foreach([['Titles', $stats['titles']], ['Movies', $stats['movies']], ['Series', $stats['series']]] as [$label, $val])
                        <div class="rounded-2xl border border-white/10 bg-black/30 px-5 py-3">
                            <div class="font-display text-3xl font-black text-white">{{ $val }}</div>
                            <div class="text-[10px] font-semibold uppercase tracking-widest text-zinc-400">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    @include('partials.home', ['showHero' => true, 'heroClass' => 'mt-10'])
</x-app-layout>
