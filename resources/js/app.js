import './bootstrap';
import '@fontsource-variable/inter';
import '@fontsource-variable/outfit';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

/* ---- Live countdown (days / hours / minutes / seconds) ---- */
Alpine.data('countdown', (iso) => ({
    d: '00', h: '00', m: '00', s: '00', done: false, t: null,
    init() {
        const target = new Date(iso).getTime();
        const pad = (n) => String(n).padStart(2, '0');
        const tick = () => {
            const diff = target - Date.now();
            if (diff <= 0) { this.done = true; clearInterval(this.t); return; }
            this.d = pad(Math.floor(diff / 864e5));
            this.h = pad(Math.floor(diff / 36e5) % 24);
            this.m = pad(Math.floor(diff / 6e4) % 60);
            this.s = pad(Math.floor(diff / 1e3) % 60);
        };
        tick();
        this.t = setInterval(tick, 1000);
    },
}));

/* ---- Hero slideshow ---- */
Alpine.data('hero', (count) => ({
    i: 0, timer: null,
    init() {
        if (count < 2) return;
        this.start();
    },
    start() {
        if (this.timer) clearInterval(this.timer);
        this.timer = setInterval(() => this.next(), 5000);
    },
    next() { this.i = (this.i + 1) % count; },
    go(n) { this.i = n; this.start(); },
}));

/* ---- Horizontal rail with arrow buttons ---- */
Alpine.data('rail', () => ({
    atStart: true, atEnd: false,
    init() { this.$nextTick(() => this.sync()); },
    sync() {
        const el = this.$refs.track;
        this.atStart = el.scrollLeft < 8;
        this.atEnd = el.scrollLeft + el.clientWidth >= el.scrollWidth - 8;
    },
    by(dir) {
        const el = this.$refs.track;
        el.scrollBy({ left: dir * el.clientWidth * 0.85, behavior: 'smooth' });
    },
}));

/* ---- "/" search overlay with live suggestions ---- */
Alpine.data('searchOverlay', (url) => ({
    open: false, q: '', items: [], idx: 0, loading: false, ctl: null,
    init() {
        window.addEventListener('keydown', (e) => {
            const tag = (e.target.tagName || '').toLowerCase();
            const typing = tag === 'input' || tag === 'textarea' || tag === 'select' || e.target.isContentEditable;
            if (e.key === '/' && !typing && !this.open) { e.preventDefault(); this.show(); }
            if ((e.key === 'k' && (e.metaKey || e.ctrlKey))) { e.preventDefault(); this.show(); }
        });
        window.addEventListener('open-search', () => this.show());
    },
    show() {
        this.open = true;
        document.body.classList.add('overflow-hidden');
        this.fetchItems();
        this.$nextTick(() => this.$refs.input && this.$refs.input.focus());
    },
    hide() { this.open = false; document.body.classList.remove('overflow-hidden'); },
    async fetchItems() {
        this.ctl && this.ctl.abort();
        this.ctl = new AbortController();
        this.loading = true;
        try {
            const r = await fetch(`${url}?q=${encodeURIComponent(this.q)}`, { signal: this.ctl.signal, headers: { Accept: 'application/json' } });
            this.items = await r.json();
            this.idx = 0;
        } catch (e) { /* aborted */ }
        this.loading = false;
    },
    move(n) {
        if (!this.items.length) return;
        this.idx = (this.idx + n + this.items.length) % this.items.length;
    },
    go() {
        if (this.items[this.idx] && this.q.trim() === '' ) { window.location = this.items[this.idx].url; return; }
        if (this.items[this.idx]) { window.location = this.items[this.idx].url; return; }
        if (this.q.trim()) window.location = `/?search=${encodeURIComponent(this.q)}`;
    },
}));

Alpine.start();
