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
            return Category::withCount('articles')
                ->having('articles_count', '>', 0)
                ->orderBy('articles_count', 'desc')
                ->take(10)
                ->get();
        });

        // Get featured articles (admin controlled via is_featured flag)
        $featuredArticles = Article::published()
            ->with(['category', 'user', 'tags'])
            ->where(function ($query) {
                $query->where('is_featured', true)
                    ->orWhere('display_priority', '>', 0);
            })
            ->byPriority()
            ->take(4) // Main hero + sidebar featured only
            ->get();

        // If no featured articles, fallback to latest
        if ($featuredArticles->isEmpty()) {
            $featuredArticles = Article::published()
                ->with(['category', 'user', 'tags'])
                ->orderBy('published_at', 'desc')
                ->take(4)
                ->get();
        }

        // Get breaking news (latest 5 articles for ticker)
        $breakingNews = Article::published()
            ->select('id', 'title', 'slug', 'published_at')
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        // Get popular articles (admin controlled via is_popular flag)
        $popularArticles = Article::published()
            ->with(['category', 'user'])
            ->popular()
            ->byPriority()
            ->take(5)
            ->get();

        // Fallback to most viewed if no popular articles marked
        if ($popularArticles->isEmpty()) {
            $popularArticles = Article::published()
                ->with(['category', 'user'])
                ->orderBy('views_count', 'desc')
                ->orderBy('published_at', 'desc')
                ->take(5)
                ->get();
        }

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

        $politicsArticles = Article::published()
            ->with(['category', 'user'])
            ->whereIn('category_id', $politicsCategoryIds)
            ->orderBy('published_at', 'desc')
            ->take(4)
            ->get();

        $sportsArticles = Article::published()
            ->with(['category', 'user'])
            ->whereIn('category_id', $sportsCategoryIds)
            ->orderBy('published_at', 'desc')
            ->take(4)
            ->get();

        $cultureArticles = Article::published()
            ->with(['category', 'user'])
            ->whereIn('category_id', $cultureCategoryIds)
            ->orderBy('published_at', 'desc')
            ->take(4)
            ->get();

        // Get other news articles (separate from featured)
        $otherArticles = Article::published()
            ->with(['category', 'user'])
            ->whereNotIn('id', $featuredArticles->pluck('id'))
            ->orderBy('published_at', 'desc')
            ->take(9) // 3x3 grid for "LAINNYA" section
            ->get();

        // Get latest articles (most recent published)
        $latestArticles = Article::published()
            ->with(['category', 'user'])
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        // Cache popular tags
        $popularTags = cache()->remember('homepage.popular_tags', 300, function () {
            return Tag::withCount('articles')
                ->having('articles_count', '>', 0)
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
            ->with(['category', 'user', 'tags'])
            ->when($query, function ($queryBuilder) use ($query) {
                $queryBuilder->where(function ($q) use ($query) {
                    $q->where('title', 'like', '%'.$query.'%')
                        ->orWhere('content', 'like', '%'.$query.'%')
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

        $categories = Category::withCount('articles')
            ->orderBy('name')
            ->get();

        $popularArticles = Article::published()
            ->with(['category', 'user'])
            ->take(5)
            ->get();

        $latestArticles = Article::published()
            ->with(['category', 'user'])
            ->take(5)
            ->get();

        $popularTags = Tag::withCount('articles')
            ->orderBy('articles_count', 'desc')
            ->take(10)
            ->get();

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
