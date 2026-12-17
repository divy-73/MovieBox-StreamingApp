@php
    $uid = \Illuminate\Support\Str::random(6);
@endphp
<svg {{ $attributes->merge(['class' => 'h-10 w-10 shrink-0']) }} viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="MovieBox logo">
    <defs>
        <linearGradient id="mb-bg-{{ $uid }}" x1="6" y1="4" x2="58" y2="60" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#242019" />
            <stop offset="100%" stop-color="#110f0e" />
        </linearGradient>
        <linearGradient id="mb-brand-{{ $uid }}" x1="12" y1="12" x2="52" y2="54" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#ff6a4d" />
            <stop offset="55%" stop-color="#ff4533" />
            <stop offset="100%" stop-color="#d92a1c" />
        </linearGradient>
        <linearGradient id="mb-play-{{ $uid }}" x1="25" y1="22" x2="45" y2="42" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#ffffff" />
            <stop offset="100%" stop-color="#fde68a" />
        </linearGradient>
    </defs>

    {{-- Outer cinema badge --}}
    <rect x="3" y="3" width="58" height="58" rx="16" fill="url(#mb-bg-{{ $uid }})" stroke="url(#mb-brand-{{ $uid }})" stroke-width="2" />

    {{-- Subtle inner film-frame border --}}
    <rect x="9" y="9" width="46" height="46" rx="11" fill="url(#mb-brand-{{ $uid }})" fill-opacity="0.14" stroke="#ffffff" stroke-opacity="0.12" stroke-width="1" />

    {{-- Film sprocket notches (top & bottom) --}}
    <rect x="16" y="12.5" width="6" height="3" rx="1.5" fill="#ff6a4d" fill-opacity="0.85" />
    <rect x="29" y="12.5" width="6" height="3" rx="1.5" fill="#f6bd41" fill-opacity="0.9" />
    <rect x="42" y="12.5" width="6" height="3" rx="1.5" fill="#ff6a4d" fill-opacity="0.85" />

    <rect x="16" y="48.5" width="6" height="3" rx="1.5" fill="#ff6a4d" fill-opacity="0.85" />
    <rect x="29" y="48.5" width="6" height="3" rx="1.5" fill="#f6bd41" fill-opacity="0.9" />
    <rect x="42" y="48.5" width="6" height="3" rx="1.5" fill="#ff6a4d" fill-opacity="0.85" />

    {{-- Glowing center cinema box + play button --}}
    <rect x="17" y="19" width="30" height="26" rx="7" fill="url(#mb-brand-{{ $uid }})" />
    <path d="M27.5 25.8C27.5 24.9 28.48 24.35 29.25 24.82L39.6 31.02C40.35 31.47 40.35 32.53 39.6 32.98L29.25 39.18C28.48 39.65 27.5 39.1 27.5 38.2V25.8Z" fill="url(#mb-play-{{ $uid }})" />
</svg>
