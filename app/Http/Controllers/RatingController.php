<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Rating::updateOrCreate(
            ['user_id' => Auth::id(), 'movie_id' => $request->movie_id],
            ['rating' => $request->rating]
        );

        if ($request->expectsJson()) {
            $movie = Movie::withCount('ratings')->withAvg('ratings', 'rating')->find($request->movie_id);
            $counts = $movie->ratings()->selectRaw('rating, COUNT(*) as total')->groupBy('rating')->pluck('total', 'rating');
            $breakdown = collect([5, 4, 3, 2, 1])->mapWithKeys(fn ($s) => [$s => (int) ($counts[$s] ?? 0)]);

            return response()->json([
                'message' => 'Rating submitted!',
                'average_rating' => round((float) ($movie->ratings_avg_rating ?? 0), 1),
                'ratings_count' => (int) $movie->ratings_count,
                'breakdown' => $breakdown,
            ]);
        }

        return back()->with('success', 'Rating submitted!');
    }
}
