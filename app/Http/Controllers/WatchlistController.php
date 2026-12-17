<?php

namespace App\Http\Controllers;

use App\Models\Watchlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WatchlistController extends Controller
{
    public function index()
    {
        $watchlists = Auth::user()->watchlists()->with(['movie' => fn ($q) => $q->withAvg('ratings', 'rating')])->latest()->get();
        return view('watchlist.index', compact('watchlists'));
    }

    public function store(Request $request)
    {
        $request->validate(['movie_id' => 'required|exists:movies,id']);
        
        Watchlist::firstOrCreate([
            'user_id' => Auth::id(),
            'movie_id' => $request->movie_id,
        ]);

        return back()->with('success', 'Added to watchlist!');
    }

    /** Add when missing, remove when present (used by the heart buttons). */
    public function toggle(Request $request)
    {
        $request->validate(['movie_id' => 'required|exists:movies,id']);

        $existing = Watchlist::where('user_id', Auth::id())->where('movie_id', $request->movie_id)->first();

        if ($existing) {
            $existing->delete();
            $inWatchlist = false;
            $message = 'Removed from watchlist.';
        } else {
            Watchlist::create(['user_id' => Auth::id(), 'movie_id' => $request->movie_id]);
            $inWatchlist = true;
            $message = 'Added to your watchlist.';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'in_watchlist' => $inWatchlist,
                'count' => Auth::user()->watchlists()->count(),
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function destroy(Watchlist $watchlist)
    {
        if ($watchlist->user_id === Auth::id()) {
            $watchlist->delete();
        }
        return back()->with('success', 'Removed from watchlist!');
    }
}
