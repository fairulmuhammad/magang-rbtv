<?php

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\User;
use App\Services\ArticleWorkflowService;
use Illuminate\Auth\Access\AuthorizationException;

test('writer can submit own draft article', function () {
    $writer = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->draft()->create([
        'user_id' => $writer->id,
        'workflow_status' => WorkflowStatus::Draft->value,
    ]);

    expect($writer->can('submit', $article))->toBeTrue();
});

test('writer cannot review article', function () {
    $writer = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::Submitted->value,
    ]);

    expect($writer->can('review', $article))->toBeFalse();
});

test('editor can review submitted article', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::Submitted->value,
    ]);

    expect($editor->can('review', $article))->toBeTrue();
});

test('editor can approve reviewed article', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::Reviewed->value,
    ]);

    expect($editor->can('approve', $article))->toBeTrue();
});

test('editor cannot publish without approved status', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::Submitted->value,
    ]);

    expect($editor->can('publish', $article))->toBeFalse();
});

test('workflow service transitions approved article to published', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $article = Article::factory()->draft()->create([
        'workflow_status' => WorkflowStatus::Approved->value,
    ]);

    $service = app(ArticleWorkflowService::class);
    $updated = $service->transition($article, WorkflowStatus::Published, $admin);

    expect($updated->workflow_status)->toBe(WorkflowStatus::Published->value);
    expect($updated->status)->toBe(WorkflowStatus::Published->value);
    expect($updated->published_at)->not->toBeNull();
});

test('workflow service blocks unauthorized transition', function () {
    $writer = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::Approved->value,
        'user_id' => $writer->id,
    ]);

    $service = app(ArticleWorkflowService::class);

    expect(fn () => $service->transition($article, WorkflowStatus::Published, $writer))
        ->toThrow(AuthorizationException::class);
});
