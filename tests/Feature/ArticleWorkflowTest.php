<?php

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\ArticleWorkflowService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Notifications\DatabaseNotification;

test('writer can submit own draft article', function () {
    $writer = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'user_id' => $writer->id,
        'status' => 'draft',
        'workflow_status' => WorkflowStatus::Draft->value,
        'published_at' => null,
    ]);

    expect($writer->can('submit', $article))->toBeTrue();

    $service = app(ArticleWorkflowService::class);
    $updated = $service->transition($article, WorkflowStatus::Submitted, $writer);

    expect($updated->workflow_status)->toBe(WorkflowStatus::Submitted->value);
    expect($updated->submitted_at)->not->toBeNull();
});

test('writer cannot start review article', function () {
    $writer = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::Submitted->value,
    ]);

    expect($writer->can('startReview', $article))->toBeFalse();
});

test('editor can start review for submitted article', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::Submitted->value,
    ]);

    expect($editor->can('startReview', $article))->toBeTrue();
});

test('editor can approve under review article', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::UnderReview->value,
    ]);

    expect($editor->can('approveByEditor', $article))->toBeTrue();
});

test('editor cannot publish without approved status', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::Submitted->value,
    ]);

    expect($editor->can('publish', $article))->toBeFalse();
});

test('workflow service transitions final review article to published', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $writer = User::factory()->create(['role' => 'writer']);
    $editor = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'user_id' => $writer->id,
        'workflow_status' => WorkflowStatus::FinalReview->value,
        'status' => 'draft',
    ]);

    $service = app(ArticleWorkflowService::class);
    $updated = $service->transition($article, WorkflowStatus::Published, $admin);

    expect($updated->workflow_status)->toBe(WorkflowStatus::Published->value);
    expect($updated->status)->toBe(WorkflowStatus::Published->value);
    expect($updated->published_at)->not->toBeNull();

    expect(DatabaseNotification::query()->where('notifiable_id', $writer->id)->count())->toBe(1);
    expect(DatabaseNotification::query()->where('notifiable_id', $editor->id)->count())->toBe(1);
});

test('workflow service blocks unauthorized transition', function () {
    $writer = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::FinalReview->value,
        'user_id' => $writer->id,
    ]);

    $service = app(ArticleWorkflowService::class);

    expect(fn () => $service->transition($article, WorkflowStatus::Published, $writer))
        ->toThrow(AuthorizationException::class);

    expect(DatabaseNotification::query()->count())->toBe(0);
});

test('revision request creates notification and audit reason', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $writer = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'user_id' => $writer->id,
        'workflow_status' => WorkflowStatus::UnderReview->value,
        'status' => 'draft',
    ]);

    $service = app(ArticleWorkflowService::class);
    $service->transition($article, WorkflowStatus::RevisionRequested, $editor, 'Please verify the lead and fix the quotes.');

    $audit = AuditLog::query()
        ->where('action', 'article.workflow.transition')
        ->where('target_id', $article->id)
        ->latest('id')
        ->first();

    expect($audit)->not->toBeNull();
    expect($audit->from_status)->toBe(WorkflowStatus::UnderReview->value);
    expect($audit->to_status)->toBe(WorkflowStatus::RevisionRequested->value);
    expect($audit->reason)->toBe('Please verify the lead and fix the quotes.');
    expect(DatabaseNotification::query()->where('notifiable_id', $writer->id)->count())->toBe(1);
});
