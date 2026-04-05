<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\User;

test('article belongs to a user', function () {
    $user = User::factory()->create();
    $article = Article::factory()->create(['user_id' => $user->id]);

    expect($article->user)->toBeInstanceOf(User::class);
    expect($article->user->id)->toBe($user->id);
});

test('article belongs to a category', function () {
    $category = Category::factory()->create();
    $article = Article::factory()->create(['category_id' => $category->id]);

    expect($article->category)->toBeInstanceOf(Category::class);
    expect($article->category->id)->toBe($category->id);
});

test('article scope published only returns published articles', function () {
    Article::factory()->create([
        'status' => 'published',
        'published_at' => now()->subDay(),
    ]);

    Article::factory()->create([
        'status' => 'draft',
        'published_at' => now()->subDay(),
    ]);

    Article::factory()->create([
        'status' => 'published',
        'published_at' => now()->addDay(), // Future
    ]);

    $published = Article::published()->get();

    expect($published)->toHaveCount(1);
    expect($published->first()->status)->toBe('published');
});

test('article generates slug on creation', function () {
    $article = Article::factory()->create(['title' => 'Hello World']);

    expect($article->slug)->toBe('hello-world');
});
