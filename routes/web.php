<?php

use App\Http\Controllers\AdClickController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Apply locale middleware to all web routes
Route::middleware(['locale'])->group(function () {
    // Homepage
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Kabar Jogja Style Homepage
    Route::get('/kabar-jogja', function () {
        return view('pages.kabar-jogja-home');
    })->name('kabar-jogja-home');

    // Search
    Route::get('/search', [HomeController::class, 'search'])->name('search');

    // Articles
    Route::get('/article/{article:slug}', [ArticleController::class, 'show'])->name('article.show');

    // Categories
    Route::get('/category/{category:slug}', [ArticleController::class, 'category'])->name('category.show');

    // Tags
    Route::get('/tag/{tag:slug}', [ArticleController::class, 'tag'])->name('tag.show');

    // Ad tracking
    Route::get('/ad/click/{id}', [AdClickController::class, 'click'])->name('ad.click');
    Route::post('/ad/view/{id}', [AdClickController::class, 'view'])->name('ad.view');
});

// API endpoints for dynamic content
Route::prefix('api')->group(function () {
    Route::get('/headlines', function () {
        $articles = \App\Models\Article::published()
            ->select('title', 'slug')
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        return response()->json(['data' => $articles]);
    });

    Route::get('/search-suggestions', function () {
        $query = request()->get('q');

        if (strlen($query) < 2) {
            return response()->json(['suggestions' => []]);
        }

        $articles = \App\Models\Article::published()
            ->where('title', 'like', '%'.$query.'%')
            ->select('title', 'slug')
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        $categories = \App\Models\Category::where('name', 'like', '%'.$query.'%')
            ->select('name', 'slug')
            ->take(3)
            ->get();

        return response()->json([
            'articles' => $articles,
            'categories' => $categories,
        ]);
    });

    Route::post('/analytics/read-complete', function () {
        $data = request()->validate([
            'article_id' => 'required|exists:articles,id',
            'read_percentage' => 'required|numeric|min:0|max:100',
        ]);

        // Optional: Store read completion analytics
        \App\Models\Analytics::create([
            'article_id' => $data['article_id'],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'viewed_at' => now(),
        ]);

        return response()->json(['success' => true]);
    });
});

Route::get('/intelligent-fix', function () {
    try {
        $output = "Columns in articles:\n";
        $columns = \Illuminate\Support\Facades\Schema::getColumnListing('articles');
        $output .= implode(', ', $columns) . "\n\n";

        $output .= "Migrations:\n";
        $migrations = \Illuminate\Support\Facades\DB::table('migrations')->orderBy('id', 'desc')->take(15)->get();
        foreach ($migrations as $m) {
            $output .= "{$m->id} - {$m->migration}\n";
        }

        return response($output)->header('Content-Type', 'text/plain');
    } catch (\Exception $e) {
        return response("Error: " . $e->getMessage())->header('Content-Type', 'text/plain');
    }
});








