<?php

namespace App\Providers;

use App\Models\Movie;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (app()->isProduction()) {
            URL::forceScheme('https');
        }

        Paginator::defaultView('vendor.pagination.moviebox');
        Paginator::defaultSimpleView('vendor.pagination.moviebox');

        // Poster collage for the login / register screens.
        View::composer('layouts.guest', function ($view) {
            $view->with('collage', Movie::inRandomOrder()->take(60)->get()->filter(fn ($m) => $m->poster)->take(12)->values());
        });
    }
}
