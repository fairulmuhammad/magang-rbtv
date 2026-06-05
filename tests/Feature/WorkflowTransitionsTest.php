<?php

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\User;
use App\Services\ArticleWorkflowService;
use Illuminate\Auth\Access\AuthorizationException;

beforeEach(function () {
    // noop
});

it('blocks editor approve or requestRevisions directly from revised state', function () {
    $editor = User::factory()->create(['role' => 'editor']);

    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::Revised->value,
        'status' => WorkflowStatus::Draft->value,
    ]);

    $service = app(ArticleWorkflowService::class);

    $this->expectException(AuthorizationException::class);

    $service->transition($article, WorkflowStatus::ApprovedByEditor, $editor);
});

it('allows returnToDraft transition and creates audit log', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::FinalReview->value,
        'status' => WorkflowStatus::Draft->value,
    ]);

    $service = app(ArticleWorkflowService::class);

    $service->transition($article, WorkflowStatus::Draft, $admin, 'Not acceptable, return to draft');

    $fresh = $article->fresh();

    expect($fresh->workflow_status)->toBe(WorkflowStatus::Draft->value);

    $exists = \App\Models\AuditLog::query()
        ->where('target_type', Article::class)
        ->where('target_id', $article->id)
        ->where('to_status', WorkflowStatus::Draft->value)
        ->exists();

    expect($exists)->toBeTrue();
});
