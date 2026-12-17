@props(['movie'])
@php $avg = $movie->averageRating(); @endphp
@if($avg > 0)
    <span {{ $attributes->class(['inline-flex items-center gap-1 rounded-full bg-black/70 px-2 py-1 text-[11px] font-bold text-white backdrop-blur']) }}>
        <svg class="h-3 w-3 text-gold" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.5 6 .8-4.4 4.2 1.1 6-5.3-2.9-5.3 2.9 1.1-6L1.4 7.8l6-.8z"/></svg>
        {{ number_format($avg, 1) }}
    </span>
@endif
