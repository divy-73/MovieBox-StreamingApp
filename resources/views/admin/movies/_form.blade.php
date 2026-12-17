@php $m = $movie ?? null; @endphp
@if($errors->any())
    <div class="mb-6 rounded-2xl border border-brand/40 bg-brand/10 p-4 text-sm text-brand-soft">
        <p class="font-semibold">Please fix the following:</p>
        <ul class="mt-1 list-inside list-disc">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif
<div class="grid gap-6 sm:grid-cols-2"
     x-data="{
        posterUrl: @js(old('poster_url', $m?->poster_url ?? '')),
        posterFileUrl: '',
        posterError: false,
        videoUrl: @js(old('video_url', $m?->video_url ?? '')),
        get previewPoster() {
            return this.posterFileUrl || (this.posterUrl ? this.posterUrl.trim() : '');
        },
        get youtubeId() {
            if (!this.videoUrl) return null;
            const match = this.videoUrl.trim().match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/))([A-Za-z0-9_-]{11})/);
            return match ? match[1] : null;
        },
        onPosterFile(e) {
            const file = e.target.files?.[0];
            if (this.posterFileUrl) URL.revokeObjectURL(this.posterFileUrl);
            this.posterFileUrl = file ? URL.createObjectURL(file) : '';
            this.posterError = false;
        }
     }">
    <div class="sm:col-span-2"><label class="label">Title</label><input type="text" name="title" required value="{{ old('title', $m?->title) }}" class="field"></div>
    @foreach([
        'language' => ['Language', ['Hindi', 'English']],
        'type' => ['Type', ['Movie', 'Web Series']],
        'category' => ['Collection', ['New Uploaded', 'Upcoming', 'Best of All Time']],
    ] as $name => [$label, $opts])
        <div>
            <label class="label">{{ $label }}</label>
            <select name="{{ $name }}" required class="field">
                @foreach($opts as $o)<option value="{{ $o }}" @selected(old($name, $m?->$name) === $o)>{{ $o }}</option>@endforeach
            </select>
        </div>
    @endforeach
    <div><label class="label">Release date</label><input type="date" name="release_date" value="{{ old('release_date', $m?->release_date?->toDateString()) }}" class="field"></div>
    <div><label class="label">Genre</label><input type="text" name="genre" value="{{ old('genre', $m?->genre) }}" class="field" placeholder="Action, Drama…"></div>
    <div><label class="label">Cast</label><input type="text" name="cast" value="{{ old('cast', $m?->cast) }}" class="field" placeholder="Actor, Actor…"></div>
    <div class="sm:col-span-2"><label class="label">Description</label><textarea name="description" rows="4" class="field">{{ old('description', $m?->description) }}</textarea></div>

    <div>
        <label class="label">Poster URL</label>
        <input type="text" name="poster_url" x-model="posterUrl" @input="posterError = false" class="field" placeholder="https://… or /posters/name.jpg">
    </div>
    <div>
        <label class="label">…or upload poster</label>
        <input type="file" name="poster_image" accept="image/*" @change="onPosterFile($event)" class="field !p-2 file:mr-3 file:rounded-full file:border-0 file:bg-white/10 file:px-4 file:py-1.5 file:text-sm file:font-semibold file:text-white">
    </div>
    <div class="sm:col-span-2">
        <label class="label">Video URL (YouTube)</label>
        <input type="url" name="video_url" x-model="videoUrl" class="field" placeholder="https://www.youtube.com/watch?v=…">
    </div>

    {{-- Live Media Preview --}}
    <div class="sm:col-span-2 rounded-2xl border border-white/10 bg-ink-900/60 p-4 sm:p-5">
        <div class="mb-3 flex items-center justify-between">
            <span class="label !mb-0">Live Media Preview</span>
            <span class="text-xs text-zinc-500">Updates automatically as you type or upload</span>
        </div>
        <div class="grid gap-5 sm:grid-cols-[140px_1fr] items-start">
            {{-- Poster Preview --}}
            <div>
                <p class="mb-2 text-xs font-medium text-zinc-400">Poster (2:3)</p>
                <div class="relative aspect-[2/3] w-36 overflow-hidden rounded-xl border border-white/10 bg-ink-800">
                    <template x-if="previewPoster && !posterError">
                        <img :src="previewPoster"
                             x-on:error="posterError = true"
                             alt="Poster preview"
                             class="h-full w-full object-cover">
                    </template>
                    <div x-show="!previewPoster || posterError"
                         class="flex h-full w-full flex-col items-center justify-center p-3 text-center text-xs text-zinc-500">
                        <svg class="mb-1.5 h-6 w-6 text-zinc-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                        <span x-text="posterError ? 'Could not load image' : 'No poster yet'"></span>
                    </div>
                </div>
            </div>

            {{-- Video Preview --}}
            <div>
                <p class="mb-2 text-xs font-medium text-zinc-400">Video Preview (16:9)</p>
                <div class="relative aspect-video w-full overflow-hidden rounded-xl border border-white/10 bg-ink-800">
                    <template x-if="youtubeId">
                        <iframe class="absolute inset-0 h-full w-full"
                                :src="`https://www.youtube.com/embed/${youtubeId}?rel=0`"
                                title="Video preview"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen></iframe>
                    </template>
                    <div x-show="!youtubeId"
                         class="flex h-full w-full flex-col items-center justify-center p-4 text-center text-xs text-zinc-500">
                        <svg class="mb-1.5 h-7 w-7 text-zinc-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        <span x-text="videoUrl.trim() ? 'Enter a valid YouTube URL to preview' : 'Paste a YouTube URL above to preview video'"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
