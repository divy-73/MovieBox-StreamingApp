@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex flex-wrap items-center justify-center gap-2">
        @if ($paginator->onFirstPage())
            <span class="rounded-full border border-white/5 px-4 py-2 text-sm text-zinc-600">← Prev</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}#browse" rel="prev" class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-white transition hover:border-white/30">← Prev</a>
        @endif

        @if(method_exists($paginator, 'getUrlRange'))
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-1 text-zinc-600">{{ $element }}</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="grid h-10 w-10 place-items-center rounded-full bg-gradient-to-br from-brand to-brand-soft text-sm font-bold text-white shadow-glow">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}#browse" class="grid h-10 w-10 place-items-center rounded-full border border-white/10 text-sm text-zinc-300 transition hover:border-white/30 hover:text-white">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}#browse" rel="next" class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-white transition hover:border-white/30">Next →</a>
        @else
            <span class="rounded-full border border-white/5 px-4 py-2 text-sm text-zinc-600">Next →</span>
        @endif
    </nav>
@endif
