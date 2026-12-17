@props(['movie', 'size' => 'sm'])
@php
    $v = $movie->verdict;
    $tones = [
        'gold' => 'border-gold/40 bg-gold/15 text-gold',
        'green' => 'border-emerald-400/40 bg-emerald-400/15 text-emerald-300',
        'amber' => 'border-orange-400/40 bg-orange-400/15 text-orange-300',
        'slate' => 'border-slate-400/40 bg-slate-400/15 text-slate-300',
    ];
@endphp
@if($v)
    <span {{ $attributes->class([$tones[$v['tone']], 'inline-flex items-center rounded-full border font-semibold uppercase tracking-wider', $size === 'lg' ? 'px-3.5 py-1.5 text-xs' : 'px-2.5 py-1 text-[10px]']) }}>{{ $v['label'] }}</span>
@endif
