<?php

use App\Models\Article;

test('ArticleFactory membuat artikel dengan atribut default yang benar', function () {
    // Arrange & Act
    $article = Article::factory()->make();

    // Assert
    expect($article->title)->toBeString()->not->toBeEmpty();
    expect($article->status)->toBe('published');
    expect($article->published_at)->not->toBeNull();
    expect($article->is_featured)->toBeBool();
    expect($article->views_count)->toBeInt();
});

test('ArticleFactory state draft menghasilkan artikel berstatus draft tanpa published_at', function () {
    // Arrange & Act
    $article = Article::factory()->draft()->make();

    // Assert
    expect($article->status)->toBe('draft');
    expect($article->published_at)->toBeNull();
});

test('ArticleFactory state archived menghasilkan artikel berstatus archived', function () {
    // Arrange & Act
    $article = Article::factory()->archived()->make();

    // Assert
    expect($article->status)->toBe('archived');
});
