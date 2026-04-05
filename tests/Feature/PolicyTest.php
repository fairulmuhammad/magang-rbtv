<?php

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\User;

test('editor cannot delete users', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $targetUser = User::factory()->create(['role' => 'writer']);

    $this->actingAs($editor);

    expect($editor->can('delete', $targetUser))->toBeFalse();
});

test('admin can delete users', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $targetUser = User::factory()->create(['role' => 'writer']);

    $this->actingAs($admin);

    expect($admin->can('delete', $targetUser))->toBeTrue();
});

test('admin cannot delete themselves', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin);

    expect($admin->can('delete', $admin))->toBeFalse();
});

test('editor can view any article', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create();

    $this->actingAs($editor);

    expect($editor->can('view', $article))->toBeTrue();
});

test('writer can only edit own articles', function () {
    $writer = User::factory()->create(['role' => 'writer']);
    $otherWriter = User::factory()->create(['role' => 'writer']);

    $ownArticle = Article::factory()->create(['user_id' => $writer->id]);
    $otherArticle = Article::factory()->create(['user_id' => $otherWriter->id]);

    $this->actingAs($writer);

    expect($writer->can('update', $ownArticle))->toBeTrue();
    expect($writer->can('update', $otherArticle))->toBeFalse();
});

test('editor can edit any article', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $writer = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create(['user_id' => $writer->id]);

    $this->actingAs($editor);

    expect($editor->can('update', $article))->toBeTrue();
});

test('admin can edit any article', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $writer = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create(['user_id' => $writer->id]);

    $this->actingAs($admin);

    expect($admin->can('update', $article))->toBeTrue();
});

test('only admin and editor can delete articles', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $editor = User::factory()->create(['role' => 'editor']);
    $writer = User::factory()->create(['role' => 'writer']);

    $article = Article::factory()->create();

    expect($admin->can('delete', $article))->toBeTrue();
    expect($editor->can('delete', $article))->toBeTrue();
    expect($writer->can('delete', $article))->toBeFalse();
});

test('only admin and editor can publish articles', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $editor = User::factory()->create(['role' => 'editor']);
    $writer = User::factory()->create(['role' => 'writer']);

    $article = Article::factory()->draft()->create([
        'workflow_status' => WorkflowStatus::Approved->value,
    ]);

    expect($admin->can('publish', $article))->toBeTrue();
    expect($editor->can('publish', $article))->toBeTrue();
    expect($writer->can('publish', $article))->toBeFalse();
});

test('only admin can view user list', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $editor = User::factory()->create(['role' => 'editor']);

    expect($admin->can('viewAny', User::class))->toBeTrue();
    expect($editor->can('viewAny', User::class))->toBeFalse();
});

test('only admin can create users', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $editor = User::factory()->create(['role' => 'editor']);

    expect($admin->can('create', User::class))->toBeTrue();
    expect($editor->can('create', User::class))->toBeFalse();
});
