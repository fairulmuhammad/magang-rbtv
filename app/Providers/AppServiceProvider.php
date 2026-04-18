<?php

namespace App\Providers;

use App\Models\Article;
use App\Observers\ArticleObserver;
use Filament\Facades\Filament;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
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
        Article::observe(ArticleObserver::class);
        \Illuminate\Database\Eloquent\Model::preventLazyLoading(!$this->app->isProduction());

        // Share categories only for the public site layout.
        view()->composer('layouts.app', function ($view) {
            $categories = \App\Models\Category::select('id', 'name', 'slug')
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
