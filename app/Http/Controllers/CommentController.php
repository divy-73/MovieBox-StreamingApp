<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'content' => 'required|string|max:1000',
        ]);

        $comment = Comment::create([
            'user_id' => Auth::id(),
            'movie_id' => $request->movie_id,
            'content' => $request->content,
        ]);

        if ($request->expectsJson()) {
            $user = Auth::user();
            $count = Movie::find($request->movie_id)?->comments()->count() ?? 0;

            return response()->json([
                'message' => 'Comment posted!',
                'comments_count' => $count,
                'comment' => [
                    'id' => $comment->id,
                    'user_name' => $user->name,
                    'user_initial' => Str::upper(Str::substr($user->name, 0, 1)),
                    'content' => $comment->content,
                    'created_at' => 'Just now',
                ],
            ]);
        }

        return back()->with('success', 'Comment posted!');
    }
}
