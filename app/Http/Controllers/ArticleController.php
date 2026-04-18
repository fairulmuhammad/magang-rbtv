<?php

namespace App\Http\Controllers;

use App\Models\Analytics;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * Show article detail page
     */
    public function show(Article $article): View
    {
        // Check if article is published
        if ($article->status !== 'published') {
            abort(404);
        }

        // Record analytics and increment view count
        Analytics::recordView($article->id);
        $article->increment('views_count');

        // Get related articles from mixed categories (not just same category)
        $relatedArticles = cache()->remember("article.{$article->id}.related", 300, function () use ($article) {
            return Article::published()
                ->select('id', 'title', 'slug', 'featured_image_url', 'category_id', 'user_id', 'published_at', 'views_count')
                ->with(['category:id,name,slug', 'user:id,name'])
                ->where('id', '!=', $article->id)
                ->orderBy('published_at', 'desc')
                ->take(10)
                ->get();
        });

        $categories = cache()->remember('article.sidebar.categories', 300, function () {
            return Category::select('id', 'name', 'slug')
                ->orderBy('name')
                ->get();
        });

        // Get popular articles ordered by view count
        $popularArticles = cache()->remember('article.sidebar.popular_articles', 300, function () {
            return Article::published()
                ->select('id', 'title', 'slug', 'category_id', 'user_id', 'published_at', 'views_count')
                ->with(['category:id,name,slug', 'user:id,name'])
                ->orderBy('views_count', 'desc')
                ->orderBy('published_at', 'desc')
                ->take(5)
                ->get();
        });

        // Get latest articles different from current article
        $latestArticles = cache()->remember("article.{$article->id}.latest", 300, function () use ($article) {
            return Article::published()
                ->select('id', 'title', 'slug', 'category_id', 'user_id', 'published_at', 'views_count')
                ->with(['category:id,name,slug', 'user:id,name'])
                ->where('id', '!=', $article->id)
                ->orderBy('published_at', 'desc')
                ->take(5)
                ->get();
        });

        $popularTags = cache()->remember('article.sidebar.popular_tags', 300, function () {
            return Tag::withCount('articles')
                ->orderBy('articles_count', 'desc')
                ->take(10)
                ->get();
        });

        return view('pages.article', compact(
            'article',
            'relatedArticles',
            'categories',
            'popularArticles',
            'latestArticles',
            'popularTags'
        ));
    }

    /**
     * Show articles by category
     */
    public function category(Category $category): View
    {
        $articles = Article::published()
            ->select('id', 'title', 'slug', 'excerpt', 'featured_image_url', 'category_id', 'user_id', 'published_at', 'views_count')
            ->with(['category:id,name,slug', 'user:id,name', 'tags:id,name,slug'])
            ->where('category_id', $category->id)
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        $categories = cache()->remember('article.sidebar.categories', 300, function () {
            return Category::select('id', 'name', 'slug')
                ->orderBy('name')
                ->get();
        });

        $popularArticles = cache()->remember('article.sidebar.popular_articles', 300, function () {
            return Article::published()
                ->select('id', 'title', 'slug', 'category_id', 'user_id', 'published_at', 'views_count')
                ->with(['category:id,name,slug', 'user:id,name'])
                ->orderBy('views_count', 'desc')
                ->orderBy('published_at', 'desc')
                ->take(5)
                ->get();
        });

        $latestArticles = cache()->remember('article.sidebar.latest_articles', 300, function () {
            return Article::published()
                ->select('id', 'title', 'slug', 'category_id', 'user_id', 'published_at', 'views_count')
                ->with(['category:id,name,slug', 'user:id,name'])
                ->orderBy('published_at', 'desc')
                ->take(5)
                ->get();
        });

        $popularTags = cache()->remember('article.sidebar.popular_tags', 300, function () {
            return Tag::withCount('articles')
                ->orderBy('articles_count', 'desc')
                ->take(10)
                ->get();
        });

        return view('pages.category', compact(
            'category',
            'articles',
            'categories',
            'popularArticles',
            'latestArticles',
            'popularTags'
        ));
    }

    /**
     * Show articles by tag
     */
    public function tag(Tag $tag): View
    {
        $articles = $tag->articles()
            ->published()
            ->select('articles.id', 'articles.title', 'articles.slug', 'articles.excerpt', 'articles.featured_image_url', 'articles.category_id', 'articles.user_id', 'articles.published_at', 'articles.views_count')
            ->with(['category:id,name,slug', 'user:id,name', 'tags:id,name,slug'])
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        $categories = cache()->remember('article.sidebar.categories', 300, function () {
            return Category::select('id', 'name', 'slug')
                ->orderBy('name')
                ->get();
        });

        $popularArticles = cache()->remember('article.sidebar.popular_articles', 300, function () {
            return Article::published()
                ->select('id', 'title', 'slug', 'category_id', 'user_id', 'published_at', 'views_count')
                ->with(['category:id,name,slug', 'user:id,name'])
                ->orderBy('views_count', 'desc')
                ->orderBy('published_at', 'desc')
                ->take(5)
                ->get();
        });

        $latestArticles = cache()->remember('article.sidebar.latest_articles', 300, function () {
            return Article::published()
                ->select('id', 'title', 'slug', 'category_id', 'user_id', 'published_at', 'views_count')
                ->with(['category:id,name,slug', 'user:id,name'])
                ->orderBy('published_at', 'desc')
                ->take(5)
                ->get();
        });

        $popularTags = cache()->remember('article.sidebar.popular_tags', 300, function () {
            return Tag::withCount('articles')
                ->orderBy('articles_count', 'desc')
                ->take(10)
                ->get();
        });

        return view('pages.tag', compact(
            'tag',
            'articles',
            'categories',
            'popularArticles',
            'latestArticles',
            'popularTags'
        ));
    }
}
