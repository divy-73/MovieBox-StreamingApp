<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\WatchlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MovieController::class, 'index'])->name('home');
Route::get('/pick-for-me', [MovieController::class, 'random'])->name('movies.random');
Route::get('/search/suggest', [MovieController::class, 'suggest'])->name('search.suggest');
Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [MovieController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/ratings', [RatingController::class, 'store'])->name('ratings.store');
    Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
    
    Route::get('/watchlist', [WatchlistController::class, 'index'])->name('watchlist.index');
    Route::post('/watchlist', [WatchlistController::class, 'store'])->name('watchlist.store');
    Route::post('/watchlist/toggle', [WatchlistController::class, 'toggle'])->name('watchlist.toggle');
    Route::delete('/watchlist/{watchlist}', [WatchlistController::class, 'destroy'])->name('watchlist.destroy');
});

Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/movies/create', [AdminController::class, 'create'])->name('movies.create');
    Route::post('/movies', [AdminController::class, 'store'])->name('movies.store');
    Route::get('/movies/{movie}/edit', [AdminController::class, 'edit'])->name('movies.edit');
    Route::put('/movies/{movie}', [AdminController::class, 'update'])->name('movies.update');
    Route::patch('/movies/{movie}/toggle-featured', [AdminController::class, 'toggleFeatured'])->name('movies.toggle-featured');
    Route::delete('/movies/{movie}', [AdminController::class, 'destroy'])->name('movies.destroy');
    Route::patch('/users/{user}/toggle-suspend', [AdminController::class, 'toggleSuspend'])->name('users.toggle-suspend');
});

require __DIR__.'/auth.php';
