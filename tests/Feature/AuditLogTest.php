<?php

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\ArticleWorkflowService;

test('workflow transition creates audit log entry', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $article = Article::factory()->draft()->create([
        'workflow_status' => WorkflowStatus::Approved->value,
    ]);

    $service = app(ArticleWorkflowService::class);
    $service->transition($article, WorkflowStatus::Published, $admin);

    $audit = AuditLog::query()
        ->where('action', 'article.workflow.transition')
        ->where('target_type', Article::class)
        ->where('target_id', $article->id)
        ->latest('id')
        ->first();

    expect($audit)->not->toBeNull();
    expect($audit->actor_id)->toBe($admin->id);
    expect($audit->old_values['workflow_status'])->toBe(WorkflowStatus::Approved->value);
    expect($audit->new_values['workflow_status'])->toBe(WorkflowStatus::Published->value);
});
