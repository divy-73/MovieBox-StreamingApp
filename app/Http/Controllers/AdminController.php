<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $movies = Movie::withAvg('ratings', 'rating')
            ->withCount(['ratings', 'comments', 'watchlists'])
            ->latest('id')
            ->get();

        $users = User::with(['watchlists.movie', 'ratings.movie'])
            ->withCount(['watchlists', 'ratings', 'comments'])
            ->latest('id')
            ->get();

        $topMovies = $movies
            ->sortByDesc(fn ($m) => [$m->watchlists_count, $m->ratings_avg_rating ?? 0])
            ->take(3)
            ->values();

        $chartMovies = $movies
            ->sortByDesc('watchlists_count')
            ->take(10)
            ->values();

        $stats = [
            'titles' => $movies->count(),
            'movies' => $movies->where('type', 'Movie')->count(),
            'series' => $movies->where('type', 'Web Series')->count(),
            'users' => $users->count(),
            'ratings' => \App\Models\Rating::count(),
            'comments' => \App\Models\Comment::count(),
        ];

        return view('admin.dashboard', compact('movies', 'users', 'stats', 'topMovies', 'chartMovies'));
    }

    public function create()
    {
        return view('admin.movies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'language' => 'required|string',
            'type' => 'required|string',
            'category' => 'required|string',
            'genre' => 'nullable|string',
            'cast' => 'nullable|string',
            'description' => 'nullable|string',
            'poster_url' => 'nullable|string',
            'poster_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'video_url' => 'nullable|url',
            'release_date' => 'nullable|date',
        ]);

        if ($request->hasFile('poster_image')) {
            $path = $request->file('poster_image')->store('posters', 'public');
            $validated['poster_url'] = '/storage/' . $path;
        }

        Movie::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Movie added successfully!');
    }

    public function edit(Movie $movie)
    {
        return view('admin.movies.edit', compact('movie'));
    }

    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'language' => 'required|string',
            'type' => 'required|string',
            'category' => 'required|string',
            'genre' => 'nullable|string',
            'cast' => 'nullable|string',
            'description' => 'nullable|string',
            'poster_url' => 'nullable|string',
            'poster_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'video_url' => 'nullable|url',
            'release_date' => 'nullable|date',
        ]);

        if ($request->hasFile('poster_image')) {
            $path = $request->file('poster_image')->store('posters', 'public');
            $validated['poster_url'] = '/storage/' . $path;
        }

        $movie->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Movie updated successfully!');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Movie deleted successfully!');
    }

    public function toggleFeatured(Movie $movie)
    {
        $movie->update(['is_featured' => ! $movie->is_featured]);

        return redirect()->route('admin.dashboard')->with(
            'success',
            $movie->is_featured
                ? "{$movie->title} added to the front rotating hero."
                : "{$movie->title} removed from the front rotating hero."
        );
    }

    public function toggleSuspend(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')->withErrors(['user' => 'Admin accounts cannot be suspended.']);
        }

        $user->update(['is_suspended' => ! $user->is_suspended]);

        return redirect()->route('admin.dashboard')->with(
            'success',
            $user->is_suspended
                ? "{$user->name} has been suspended."
                : "{$user->name} has been reactivated."
        );
    }
}
