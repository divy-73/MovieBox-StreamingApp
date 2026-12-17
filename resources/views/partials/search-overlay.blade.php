<div x-data="searchOverlay('{{ route('search.suggest') }}')" x-show="open" x-cloak
     @keydown.escape.window="hide()" class="fixed inset-0 z-[80] flex items-start justify-center px-4 pt-[10vh]" role="dialog" aria-modal="true" aria-label="Search">
    <div class="absolute inset-0 bg-black/75 backdrop-blur-md" @click="hide()" x-transition.opacity></div>

    <div x-show="open" x-transition:enter="transition duration-200" x-transition:enter-start="opacity-0 translate-y-3 scale-[.98]"
         class="relative w-full max-w-2xl overflow-hidden rounded-3xl border border-white/10 bg-ink-900 shadow-2xl">
        <div class="flex items-center gap-3 border-b border-white/10 px-5">
            <svg class="h-5 w-5 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.3-4.3M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input x-ref="input" x-model="q" @input.debounce.150ms="fetchItems()"
                   @keydown.down.prevent="move(1)" @keydown.up.prevent="move(-1)" @keydown.enter.prevent="go()"
                   @keydown.escape.prevent="hide()"
                   type="text" placeholder="Search a movie, series, actor or genre…" autocomplete="off"
                   class="h-16 flex-1 border-0 bg-transparent text-base text-white placeholder-zinc-500 focus:ring-0">
            <button type="button" @click="hide()" aria-label="Close search"
                    class="rounded-md border border-white/15 px-2 py-1 text-[10px] font-semibold text-zinc-400 transition hover:border-white/30 hover:text-white">ESC</button>
        </div>

        <ul class="max-h-[55vh] overflow-y-auto p-2">
            <template x-for="(m, n) in items" :key="m.url">
                <li>
                    <a :href="m.url" @mouseenter="idx = n"
                       :class="idx === n ? 'bg-white/10' : ''" class="flex items-center gap-4 rounded-2xl p-2.5 transition">
                        <span class="relative h-16 w-11 shrink-0 overflow-hidden rounded-lg" :style="`background:linear-gradient(160deg,hsl(${m.hue} 55% 28%),hsl(${(m.hue+50)%360} 50% 10%))`">
                            <img x-show="m.poster" :src="m.poster" alt="" class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-display text-[15px] font-bold text-white" x-text="m.title"></span>
                            <span class="block truncate text-xs text-zinc-400" x-text="m.meta"></span>
                        </span>
                        <span x-show="idx === n" class="text-xs font-semibold text-zinc-400">↵ Open</span>
                    </a>
                </li>
            </template>
            <li x-show="!items.length && !loading" class="px-4 py-10 text-center text-sm text-zinc-400">
                No results for “<span x-text="q" class="text-white"></span>”. Try a different title or actor.
            </li>
        </ul>
        <div class="flex items-center justify-between border-t border-white/10 px-5 py-3 text-[11px] text-zinc-500">
            <span>↑ ↓ to navigate · ↵ to open</span>
            <button type="button" @click="window.location='/?search='+encodeURIComponent(q)" x-show="q.trim()" class="font-semibold text-brand-soft hover:underline">See all results →</button>
        </div>
    </div>
</div>
