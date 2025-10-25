<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Analytics;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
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
        $article->increment('view_count');

        // Get related articles from same category
        $relatedArticles = Article::published()
            ->with(['category', 'user'])
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->orderBy('published_at', 'desc')
            ->take(4)
            ->get();

        $categories = Category::withCount('articles')
            ->orderBy('name')
            ->get();

        // Get popular articles ordered by view count
        $popularArticles = Article::published()
            ->with(['category', 'user'])
            ->orderBy('view_count', 'desc')
            ->take(5)
            ->get();

        // Get latest articles different from current article
        $latestArticles = Article::published()
            ->with(['category', 'user'])
            ->where('id', '!=', $article->id)
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        $popularTags = Tag::withCount('articles')
            ->orderBy('articles_count', 'desc')
            ->take(10)
            ->get();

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
            ->with(['category', 'user', 'tags'])
            ->where('category_id', $category->id)
            ->orderBy('published_at', 'desc')
            ->paginate(12);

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
            ->with(['category', 'user', 'tags'])
            ->orderBy('published_at', 'desc')
            ->paginate(12);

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
