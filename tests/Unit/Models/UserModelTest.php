<?php

use App\Models\Article;
use App\Models\User;

test('user memiliki relasi hasMany ke Article', function () {
    // Arrange
    $user = new User();

    // Assert
    expect($user->articles())
        ->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class);
});

test('user dapat mengakses daftar artikel miliknya', function () {
    // Arrange
    $user = User::factory()->create();
    Article::factory()->count(3)->create(['user_id' => $user->id]);

    // Act
    $articles = $user->articles;

    // Assert
    expect($articles)->toHaveCount(3);
    expect($articles->first())->toBeInstanceOf(Article::class);
});

test('user role check methods mengembalikan nilai boolean yang benar', function () {
    // Arrange
    $admin  = User::factory()->create(['role' => 'admin']);
    $editor = User::factory()->create(['role' => 'editor']);
    $writer = User::factory()->create(['role' => 'writer']);

    // Assert — Admin
    expect($admin->isAdmin())->toBeTrue();
    expect($admin->isEditor())->toBeFalse();
    expect($admin->isWriter())->toBeFalse();

    // Assert — Editor
    expect($editor->isAdmin())->toBeFalse();
    expect($editor->isEditor())->toBeTrue();

    // Assert — Writer
    expect($writer->isWriter())->toBeTrue();
});
