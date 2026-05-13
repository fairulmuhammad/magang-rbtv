<?php

use App\Models\Article;
use App\Models\Category;

test('category memiliki relasi hasMany ke Article', function () {
    // Arrange
    $category = new Category();

    // Assert
    expect($category->articles())
        ->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class);
});

test('category dapat mengakses daftar artikel yang termasuk di dalamnya', function () {
    // Arrange
    $category = Category::factory()->create();
    Article::factory()->count(2)->create(['category_id' => $category->id]);

    // Act
    $articles = $category->articles;

    // Assert
    expect($articles)->toHaveCount(2);
    expect($articles->every(fn ($a) => $a->category_id === $category->id))->toBeTrue();
});
