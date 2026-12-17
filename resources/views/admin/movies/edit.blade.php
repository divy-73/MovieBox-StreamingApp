<x-app-layout title="Edit {{ $movie->title }}">
    <section class="container-x max-w-4xl pt-10">
        <a href="{{ route('admin.dashboard') }}" class="mb-4 inline-flex text-sm text-zinc-400 hover:text-white">← Back to admin</a>
        <x-section-head eyebrow="Admin" title="Edit {{ $movie->title }}" />
        <form action="{{ route('admin.movies.update', $movie) }}" method="POST" enctype="multipart/form-data" class="glass rounded-[2rem] p-6 sm:p-9">
            @csrf
            @method('PUT')
            @include('admin.movies._form', ['movie' => $movie ?? null])
            <div class="mt-8 flex justify-end gap-3 border-t border-white/10 pt-6">
                <a href="{{ route('admin.dashboard') }}" class="btn-ghost">Cancel</a>
                <button type="submit" class="btn-primary">Save changes</button>
            </div>
        </form>
    </section>
</x-app-layout>
