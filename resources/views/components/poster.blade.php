@props(['movie', 'ratio' => 'aspect-[2/3]'])
@php $h = $movie->hue; @endphp
{{-- Real poster when we have one; otherwise a generated, per-title gradient poster. --}}
<div {{ $attributes->class(['relative overflow-hidden bg-ink-800', $ratio]) }}>
    <div class="absolute inset-0 flex flex-col items-center justify-end p-4 pb-6 text-center"
         style="background: radial-gradient(120% 80% at 25% 0%, hsl({{ $h }} 75% 42% / .85), transparent 62%), linear-gradient(165deg, hsl({{ $h }} 55% 20%), hsl({{ ($h + 50) % 360 }} 50% 8%));">
        <svg class="mb-3 h-8 w-8 text-white/30" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
        <span class="font-display text-lg font-extrabold leading-tight text-white/90 line-clamp-4">{{ $movie->title }}</span>
        <span class="mt-2 text-[10px] font-semibold uppercase tracking-[.2em] text-white/50">{{ $movie->type }}</span>
    </div>
    @if($movie->poster)
        <img src="{{ $movie->poster }}" alt="{{ $movie->title }} poster" loading="lazy"
             class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
    @endif
</div>
