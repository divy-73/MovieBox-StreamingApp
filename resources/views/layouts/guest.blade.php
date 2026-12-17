<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-ink-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ request()->routeIs('register') ? 'Create account' : 'Sign in' }} · MovieBox</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('moviebox-logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <div class="grid min-h-screen lg:grid-cols-[1.1fr_.9fr]">
        {{-- Poster wall --}}
        <aside class="relative hidden overflow-hidden lg:block">
            <div class="absolute inset-0 grid -rotate-6 scale-125 grid-cols-4 gap-4 p-4 opacity-70">
                @foreach($collage->concat($collage)->take(16) as $n => $m)
                    <div class="{{ $n % 2 ? 'mt-12' : '-mt-4' }}">
                        <x-poster :movie="$m" class="rounded-2xl shadow-card ring-1 ring-white/10" />
                    </div>
                @endforeach
            </div>
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-ink-950/40 to-ink-950"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/30 to-ink-950/70"></div>
            <div class="relative flex h-full flex-col justify-between p-12">
                <a href="{{ route('home') }}" class="flex w-fit items-center gap-2.5">
                    <x-application-logo class="h-11 w-11" />
                    <span class="font-display text-2xl font-extrabold text-white">Movie<span class="text-brand">Box</span></span>
                </a>
                <div>
                    <p class="eyebrow mb-3">Your movie night starts here</p>
                    <h2 class="max-w-md text-5xl font-black leading-[1.02]">Every movie.<br>Every series.<br><span class="bg-gradient-to-r from-brand to-gold bg-clip-text text-transparent">One place.</span></h2>
                    <p class="mt-4 max-w-sm text-zinc-300">Save titles to your watchlist, rate what you’ve watched and discover what’s next.</p>
                </div>
            </div>
        </aside>

        {{-- Form --}}
        <main class="relative flex items-center justify-center px-5 py-12 sm:px-10">
            <div class="absolute -right-24 top-0 h-72 w-72 rounded-full bg-brand/15 blur-3xl"></div>
            <div class="relative w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 flex items-center gap-2.5 lg:hidden">
                    <x-application-logo class="h-10 w-10" />
                    <span class="font-display text-2xl font-extrabold text-white">Movie<span class="text-brand">Box</span></span>
                </a>
                <div class="glass rounded-[2rem] bg-ink-900/70 p-7 shadow-card sm:p-9">
                    {{ $slot }}
                </div>
                <p class="mt-6 text-center text-sm text-zinc-500"><a href="{{ route('home') }}" class="hover:text-white">← Back to browsing</a></p>
            </div>
        </main>
    </div>
</body>
</html>
