<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        return view('welcome', $this->catalogue($request));
    }

    public function dashboard(Request $request)
    {
        $data = $this->catalogue($request);
        $data['myList'] = Auth::user()->watchlists()->latest()
            ->with(['movie' => fn ($q) => $q->withAvg('ratings', 'rating')])->get()
            ->pluck('movie')->filter()->values();

        return view('dashboard', $data);
    }

    public function show(Movie $movie)
    {
        $movie->loadCount(['ratings', 'watchlists', 'comments'])->loadAvg('ratings', 'rating');
        $movie->load(['comments' => fn ($q) => $q->latest(), 'comments.user']);

        $counts = $movie->ratings()->selectRaw('rating, COUNT(*) as total')->groupBy('rating')->pluck('total', 'rating');
        $ratingBreakdown = collect([5, 4, 3, 2, 1])->mapWithKeys(fn ($s) => [$s => (int) ($counts[$s] ?? 0)]);

        $userRating = Auth::check() ? $movie->ratings()->where('user_id', Auth::id())->first() : null;
        $inWatchlist = Auth::check() ? $movie->watchlists()->where('user_id', Auth::id())->exists() : false;

        // "More like this": same type or sharing a genre, newest first.
        $firstGenre = $movie->genre_list[0] ?? null;
        $related = Movie::withAvg('ratings', 'rating')
            ->where('id', '!=', $movie->id)
            ->where(function ($q) use ($movie, $firstGenre) {
                $q->where('type', $movie->type);
                if ($firstGenre) {
                    $q->orWhere('genre', 'like', "%{$firstGenre}%");
                }
            })
            ->orderByRaw('CASE WHEN genre LIKE ? THEN 0 ELSE 1 END', ['%' . ($firstGenre ?? '~') . '%'])
            ->latest()
            ->take(6)
            ->get();

        return view('movies.show', compact('movie', 'userRating', 'inWatchlist', 'related', 'ratingBreakdown'));
    }

    /** "Pick for me" - jump to a random title. */
    public function random()
    {
        $movie = Movie::inRandomOrder()->firstOrFail();

        return redirect()->route('movies.show', $movie);
    }

    /** JSON for the "/" search overlay. */
    public function suggest(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $items = Movie::filter(['search' => $q])
            ->when($q === '', fn ($query) => $query->latest())
            ->take(7)
            ->get()
            ->map(fn (Movie $m) => [
                'title' => $m->title,
                'meta' => collect([$m->type, $m->language, $m->year])->filter()->implode(' · '),
                'poster' => $m->poster,
                'hue' => $m->hue,
                'url' => route('movies.show', $m),
            ]);

        return response()->json($items);
    }

    private function catalogue(Request $request): array
    {
        $filters = [
            'search' => trim((string) $request->query('search')),
            'category' => $request->query('category'),
            'type' => $request->query('type'),
            'language' => $request->query('language'),
            'genre' => $request->query('genre'),
        ];
        $filters = array_filter($filters, fn ($v) => filled($v));
        $isFiltered = count($filters) > 0;

        $sort = $request->query('sort', 'latest');
        $base = fn () => Movie::withAvg('ratings', 'rating')->withCount('ratings');

        $query = $base()->filter($filters);
        match ($sort) {
            'rating' => $query->orderByDesc('ratings_avg_rating')->orderBy('title'),
            'title' => $query->orderBy('title'),
            'release' => $query->orderByDesc('release_date')->orderByDesc('id'),
            default => $query->orderByDesc('id'),
        };
        $movies = $query->paginate(15)->withQueryString();

        $newUploaded = $base()->where('category', 'New Uploaded')->latest('id')->get();
        $upcoming = $base()->where('category', 'Upcoming')->orderBy('release_date')->get();
        $bestOfAllTime = $base()->where('category', 'Best of All Time')
            ->orderByDesc('ratings_avg_rating')->orderBy('id')->get();

        // Hero slides: admin-pinned featured titles first, otherwise freshest titles with a poster.
        $hero = $base()->where('is_featured', true)->latest('id')->get()
            ->filter(fn ($m) => $m->poster)->values();

        if ($hero->isEmpty()) {
            $hero = $newUploaded->filter(fn ($m) => $m->poster)->take(5)->values();
            if ($hero->count() < 3) {
                $hero = $hero->merge(
                    $bestOfAllTime->filter(fn ($m) => $m->poster)->take(5 - $hero->count())
                )->values();
            }
        }

        $categories = Movie::distinct()->orderBy('category')->pluck('category');
        $languages = Movie::distinct()->orderBy('language')->pluck('language');
        $types = Movie::distinct()->orderBy('type')->pluck('type');
        $genres = Movie::pluck('genre')
            ->flatMap(fn ($g) => array_map('trim', explode(',', (string) $g)))
            ->filter()->countBy()->sortDesc();

        $stats = [
            'titles' => Movie::count(),
            'movies' => Movie::where('type', 'Movie')->count(),
            'series' => Movie::where('type', 'Web Series')->count(),
        ];

        return compact(
            'movies', 'newUploaded', 'upcoming', 'bestOfAllTime', 'hero',
            'categories', 'languages', 'types', 'genres', 'filters', 'isFiltered', 'sort', 'stats'
        );
    }
}
