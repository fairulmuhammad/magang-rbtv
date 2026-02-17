<?php

use App\Models\Article;
use App\Models\Category;

test('category has many articles', function () {
    $category = Category::factory()->create();
    Article::factory()->count(3)->create(['category_id' => $category->id]);

    expect($category->articles)->toHaveCount(3);
    expect($category->articles->first())->toBeInstanceOf(Article::class);
});

test('category generates slug on creation', function () {
    $category = Category::factory()->create(['name' => 'Technology News']);

    expect($category->slug)->toBe('technology-news');
});

test('category updates slug when name changes', function () {
    $category = Category::factory()->create(['name' => 'Old Name']);

    $category->update(['name' => 'New Name']);

    expect($category->fresh()->slug)->toBe('new-name');
});

test('category uses slug as route key', function () {
    $category = Category::factory()->create(['name' => 'Test Category']);

    expect($category->getRouteKeyName())->toBe('slug');
});

test('category can have no articles', function () {
    $category = Category::factory()->create();

    expect($category->articles)->toHaveCount(0);
});

