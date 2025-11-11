<?php

namespace App\Providers;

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
        // Share categories with all views
        view()->composer('*', function ($view) {
            $categories = \App\Models\Category::withCount('articles')
                ->orderBy('name')
                ->take(10)
                ->get();
            $view->with('categories', $categories);
        });
    }
}
