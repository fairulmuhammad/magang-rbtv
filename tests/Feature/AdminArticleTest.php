<?php

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;

test('admin can create article via factory', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $category = Category::factory()->create();

    $this->actingAs($admin);

    $article = Article::factory()->create([
        'user_id' => $admin->id,
        'category_id' => $category->id,
        'title' => 'Test Article',
        'status' => 'draft',
    ]);

    expect($article)->toBeInstanceOf(Article::class);
    expect($article->user_id)->toBe($admin->id);
    expect($article->category_id)->toBe($category->id);
    expect($article->title)->toBe('Test Article');
});

test('admin can update article', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $article = Article::factory()->create(['user_id' => $admin->id]);

    $this->actingAs($admin);

    $article->update([
        'title' => 'Updated Title',
        'content' => 'Updated content',
    ]);

    expect($article->fresh()->title)->toBe('Updated Title');
    expect($article->fresh()->content)->toBe('Updated content');
});

test('admin can publish article', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $article = Article::factory()->draft()->create([
        'user_id' => $admin->id,
        'status' => 'draft',
        'workflow_status' => WorkflowStatus::FinalReview->value,
        'published_at' => null,
    ]);

    $this->actingAs($admin);

    expect($admin->can('publish', $article))->toBeTrue();

    $article->update([
        'status' => 'published',
        'published_at' => now(),
    ]);

    expect($article->fresh()->status)->toBe('published');
    expect($article->fresh()->published_at)->not->toBeNull();
});

test('editor can create article but cannot publish', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $category = Category::factory()->create();

    $this->actingAs($editor);

    $article = Article::factory()->create([
        'user_id' => $editor->id,
        'category_id' => $category->id,
        'status' => 'draft',
        'workflow_status' => WorkflowStatus::FinalReview->value,
    ]);

    expect($editor->can('publish', $article))->toBeFalse();
    expect($article->status)->toBe('draft');
});

test('writer cannot publish article', function () {
    $writer = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'user_id' => $writer->id,
        'status' => 'draft',
    ]);

    $this->actingAs($writer);

    expect($writer->can('publish', $article))->toBeFalse();
});

test('public user cannot access admin article routes', function () {
    $user = User::factory()->create(['role' => 'user']);

    $this->actingAs($user)
        ->get('/admin')
        ->assertStatus(403);
});
