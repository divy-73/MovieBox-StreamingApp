<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-ink-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0a0908">
    <title>{{ $attributes->get('title') ? $attributes->get('title') . ' · ' : '' }}MovieBox — Watch movies & web series</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('moviebox-logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-white focus:px-4 focus:py-2 focus:text-black">Skip to content</a>

    @include('layouts.navigation')
    @include('partials.search-overlay')

    @if (session('success') || $errors->has('movie_id'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3800)" x-show="show" x-transition x-cloak
             class="fixed bottom-6 left-1/2 z-[90] -translate-x-1/2">
            <div class="glass flex items-center gap-2.5 rounded-full bg-ink-800/90 px-5 py-3 text-sm font-medium text-white shadow-card">
                <span class="grid h-5 w-5 place-items-center rounded-full bg-emerald-500 text-[11px] text-black">✓</span>
                {{ session('success') ?? 'Something went wrong.' }}
            </div>
        </div>
    @endif

    @isset($header)
        <header class="border-b border-white/5">
            <div class="container-x py-8">{{ $header }}</div>
        </header>
    @endisset

    <main id="main">
        {{ $slot }}
    </main>

    @include('partials.footer')
</body>
</html>
