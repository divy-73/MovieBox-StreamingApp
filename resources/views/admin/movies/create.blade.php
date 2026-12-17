<x-app-layout title="Add new movie / series">
    <section class="container-x max-w-4xl pt-10">
        <a href="{{ route('admin.dashboard') }}" class="mb-4 inline-flex text-sm text-zinc-400 hover:text-white">← Back to admin</a>
        <x-section-head eyebrow="Admin" title="Add new movie / series" />
        <form action="{{ route('admin.movies.store') }}" method="POST" enctype="multipart/form-data" class="glass rounded-[2rem] p-6 sm:p-9">
            @csrf
            
            @include('admin.movies._form', ['movie' => $movie ?? null])
            <div class="mt-8 flex justify-end gap-3 border-t border-white/10 pt-6">
                <a href="{{ route('admin.dashboard') }}" class="btn-ghost">Cancel</a>
                <button type="submit" class="btn-primary">Create title</button>
            </div>
        </form>
    </section>
</x-app-layout>
