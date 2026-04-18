<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the homepage
     */
    public function index(): View
    {
        // Cache categories to avoid repeated queries
        $categories = cache()->remember('homepage.categories', 300, function () {
            return Category::query()
                ->select('id', 'name', 'slug', 'articles_count')
                ->where('articles_count', '>', 0)
                ->orderByDesc('articles_count')
                ->take(10)
                ->get();
        });

        // Get featured articles (admin controlled via is_featured flag) - cached for 5 minutes
        $featuredArticles = cache()->remember('homepage.featured_articles', 300, function () {
            $articles = Article::published()
                ->select('id', 'title', 'slug', 'excerpt', 'featured_image_url', 'category_id', 'user_id', 'published_at', 'is_featured', 'display_priority', 'views_count')
                ->with(['category:id,name,slug', 'user:id,name'])
                ->where(function ($query) {
                    $query->where('is_featured', true)
                        ->orWhere('display_priority', '>', 0);
                })
                ->byPriority()
                ->take(7) // Main hero + 6 secondary cards
                ->get();

            // If no featured articles, fallback to latest
            if ($articles->isEmpty()) {
                $articles = Article::published()
                    ->select('id', 'title', 'slug', 'excerpt', 'featured_image_url', 'category_id', 'user_id', 'published_at', 'views_count')
                    ->with(['category:id,name,slug', 'user:id,name'])
                    ->orderBy('published_at', 'desc')
                    ->take(7)
                    ->get();
            }

            return $articles;
        });

        // Get breaking news (latest 5 articles for ticker)
        $breakingNews = Article::published()
            ->select('id', 'title', 'slug', 'published_at')
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        // Get popular articles (admin controlled via is_popular flag) - cached for 10 minutes
        $popularArticles = cache()->remember('homepage.popular_articles', 600, function () {
            $articles = Article::published()
                ->select('id', 'title', 'slug', 'category_id', 'user_id', 'published_at', 'views_count')
                ->with(['category:id,name,slug', 'user:id,name'])
                ->popular()
                ->byPriority()
                ->take(5)
                ->get();

            // Fallback to most viewed if no popular articles marked
            if ($articles->isEmpty()) {
                $articles = Article::published()
                    ->select('id', 'title', 'slug', 'category_id', 'user_id', 'published_at', 'views_count')
                    ->with(['category:id,name,slug', 'user:id,name'])
                    ->orderBy('views_count', 'desc')
                    ->orderBy('published_at', 'desc')
                    ->take(5)
                    ->get();
            }

            return $articles;
        });

        // Get articles by category for sections - use category IDs instead of LIKE for performance
        $politicsCategoryIds = cache()->remember('category.politics.ids', 3600, function () {
            return Category::where('name', 'LIKE', '%Politik%')
                ->orWhere('name', 'LIKE', '%Pemerintah%')
                ->pluck('id');
        });

        $sportsCategoryIds = cache()->remember('category.sports.ids', 3600, function () {
            return Category::where('name', 'LIKE', '%Olahraga%')
                ->orWhere('name', 'LIKE', '%Sport%')
                ->pluck('id');
        });

        $cultureCategoryIds = cache()->remember('category.culture.ids', 3600, function () {
            return Category::where('name', 'LIKE', '%Budaya%')
                ->orWhere('name', 'LIKE', '%Kultur%')
                ->orWhere('name', 'LIKE', '%Wisata%')
                ->pluck('id');
        });

        // Cache category articles for 10 minutes
        $politicsArticles = cache()->remember('homepage.politics_articles', 600, function () use ($politicsCategoryIds) {
            return Article::published()
                ->select('id', 'title', 'slug', 'featured_image_url', 'category_id', 'published_at', 'views_count')
                ->with(['category:id,name,slug'])
                ->whereIn('category_id', $politicsCategoryIds)
                ->orderBy('published_at', 'desc')
                ->take(4)
                ->get();
        });

        $sportsArticles = cache()->remember('homepage.sports_articles', 600, function () use ($sportsCategoryIds) {
            return Article::published()
                ->select('id', 'title', 'slug', 'featured_image_url', 'category_id', 'published_at', 'views_count')
                ->with(['category:id,name,slug'])
                ->whereIn('category_id', $sportsCategoryIds)
                ->orderBy('published_at', 'desc')
                ->take(4)
                ->get();
        });

        $cultureArticles = cache()->remember('homepage.culture_articles', 600, function () use ($cultureCategoryIds) {
            return Article::published()
                ->select('id', 'title', 'slug', 'featured_image_url', 'category_id', 'published_at', 'views_count')
                ->with(['category:id,name,slug'])
                ->whereIn('category_id', $cultureCategoryIds)
                ->orderBy('published_at', 'desc')
                ->take(4)
                ->get();
        });

        // Get other news articles (separate from featured) - cached for 5 minutes
        $otherArticles = cache()->remember('homepage.other_articles.'.md5(implode(',', $featuredArticles->pluck('id')->toArray())), 300, function () use ($featuredArticles) {
            return Article::published()
                ->select('id', 'title', 'slug', 'excerpt', 'featured_image_url', 'category_id', 'published_at', 'views_count')
                ->with(['category:id,name,slug'])
                ->whereNotIn('id', $featuredArticles->pluck('id'))
                ->orderBy('published_at', 'desc')
                ->take(9) // 3x3 grid for "LAINNYA" section
                ->get();
        });

        // Get latest articles (most recent published) - cached for 5 minutes
        $latestArticles = cache()->remember('homepage.latest_articles', 300, function () {
            return Article::published()
                ->select('id', 'title', 'slug', 'featured_image_url', 'category_id', 'published_at', 'views_count')
                ->with(['category:id,name,slug'])
                ->orderBy('published_at', 'desc')
                ->take(5)
                ->get();
        });

        // Cache popular tags
        $popularTags = cache()->remember('homepage.popular_tags', 300, function () {
            return Tag::withCount('articles')
                ->whereHas('articles')
                ->orderBy('articles_count', 'desc')
                ->take(10)
                ->get();
        });

        return view('pages.home', compact(
            'featuredArticles',
            'otherArticles',
            'breakingNews',
            'politicsArticles',
            'sportsArticles',
            'cultureArticles',
            'categories',
            'popularArticles',
            'latestArticles',
            'popularTags'
        ));
    }

    /**
     * Search articles
     */
    public function search(Request $request): View
    {
        $query = trim($request->get('q'));

        $articles = Article::published()
            ->select('id', 'title', 'slug', 'excerpt', 'featured_image_url', 'category_id', 'user_id', 'published_at', 'views_count')
            ->with(['category:id,name,slug', 'user:id,name', 'tags:id,name,slug'])
            ->when($query, function ($queryBuilder) use ($query) {
                $queryBuilder->where(function ($q) use ($query) {
                    $q->search($query)
                        ->orWhere('excerpt', 'like', '%'.$query.'%')
                        ->orWhereHas('category', function ($categoryQuery) use ($query) {
                            $categoryQuery->where('name', 'like', '%'.$query.'%');
                        })
                        ->orWhereHas('tags', function ($tagQuery) use ($query) {
                            $tagQuery->where('name', 'like', '%'.$query.'%');
                        });
                });
            })
            ->orderBy('published_at', 'desc')
            ->paginate(5);

        $categories = cache()->remember('search.sidebar.categories', 300, function () {
            return Category::select('id', 'name', 'slug')
                ->orderBy('name')
                ->get();
        });

        $popularArticles = cache()->remember('search.sidebar.popular_articles', 300, function () {
            return Article::published()
                ->select('id', 'title', 'slug', 'category_id', 'user_id', 'published_at', 'views_count')
                ->with(['category:id,name,slug', 'user:id,name'])
                ->orderBy('views_count', 'desc')
                ->orderBy('published_at', 'desc')
                ->take(5)
                ->get();
        });

        $latestArticles = cache()->remember('search.sidebar.latest_articles', 300, function () {
            return Article::published()
                ->select('id', 'title', 'slug', 'category_id', 'user_id', 'published_at', 'views_count')
                ->with(['category:id,name,slug', 'user:id,name'])
                ->orderBy('published_at', 'desc')
                ->take(5)
                ->get();
        });

        $popularTags = cache()->remember('search.sidebar.popular_tags', 300, function () {
            return Tag::withCount('articles')
                ->orderBy('articles_count', 'desc')
                ->take(10)
                ->get();
        });

        return view('pages.search', compact(
            'articles',
            'query',
            'categories',
            'popularArticles',
            'latestArticles',
            'popularTags'
        ));
    }
}
