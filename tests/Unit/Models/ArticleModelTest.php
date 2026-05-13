<?php

use App\Models\Article;

test('article model memiliki atribut fillable yang benar', function () {
    // Arrange
    $expectedFillable = [
        'user_id', 'category_id', 'title', 'slug', 'content', 'excerpt',
        'featured_image_url', 'status', 'workflow_status',
        'submitted_at', 'reviewed_at', 'approved_at',
        'reviewed_by', 'approved_by', 'published_at',
        'revision_notes', 'revision_notes_updated_at',
        'is_featured', 'is_popular', 'is_trending',
        'display_priority', 'views_count',
    ];

    // Act
    $article = new Article();

    // Assert
    expect($article->getFillable())->toBe($expectedFillable);
});

test('article model menggunakan slug sebagai route key', function () {
    // Arrange & Act
    $article = new Article();

    // Assert
    expect($article->getRouteKeyName())->toBe('slug');
});

test('scopePublished memfilter hanya artikel dengan status published dan published_at valid', function () {
    // Arrange
    $publishedArticle = Article::factory()->create([
        'status'       => 'published',
        'published_at' => now()->subHour(),
    ]);

    $draftArticle = Article::factory()->create([
        'status'       => 'draft',
        'published_at' => null,
    ]);

    $futureArticle = Article::factory()->create([
        'status'       => 'published',
        'published_at' => now()->addDay(),
    ]);

    // Act
    $results = Article::published()->pluck('id');

    // Assert
    expect($results)->toContain($publishedArticle->id)
        ->not->toContain($draftArticle->id)
        ->not->toContain($futureArticle->id);
});

test('model article membuat slug otomatis dari judul saat creating', function () {
    // Arrange
    $user     = \App\Models\User::factory()->create();
    $category = \App\Models\Category::factory()->create();

    // Act
    $article = Article::create([
        'user_id'     => $user->id,
        'category_id' => $category->id,
        'title'       => 'Berita Terkini Kota Yogyakarta',
        'content'     => 'Isi berita panjang di sini.',
        'status'      => 'draft',
    ]);

    // Assert
    expect($article->slug)->toBe('berita-terkini-kota-yogyakarta');
});

test('article memiliki relasi belongsTo ke User dan Category', function () {
    // Arrange
    $article = new Article();

    // Assert
    expect($article->user())
        ->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class);

    expect($article->category())
        ->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class);
});
