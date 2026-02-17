<?php

namespace App\Providers;

use Filament\Facades\Filament;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\ServiceProvider;
use App\Models\Article;
use App\Observers\ArticleObserver;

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
        Article::observe(ArticleObserver::class);
        \Illuminate\Database\Eloquent\Model::preventLazyLoading(! $this->app->isProduction());

        // Share categories with all views
        view()->composer('*', function ($view) {
            $categories = \App\Models\Category::withCount('articles')
                ->orderBy('name')
                ->take(10)
                ->get();
            $view->with('categories', $categories);
        });

        // Register custom Filament admin styles
        FilamentAsset::register([
            Css::make('filament-admin-custom', asset('css/filament-admin.css')),
        ]);
    }
}
