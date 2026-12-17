@props(['eyebrow' => null, 'title', 'sub' => null])
<div {{ $attributes->class(['mb-6 flex items-end justify-between gap-4']) }}>
    <div>
        @if($eyebrow)<p class="eyebrow mb-2">{{ $eyebrow }}</p>@endif
        <h2 class="text-2xl font-extrabold sm:text-4xl">{{ $title }}</h2>
        @if($sub)<p class="mt-2 max-w-xl text-sm text-zinc-400">{{ $sub }}</p>@endif
    </div>
    <div class="flex shrink-0 items-center gap-2">{{ $slot }}</div>
</div>
