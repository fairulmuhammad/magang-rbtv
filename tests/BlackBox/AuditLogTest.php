<?php

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\ArticleWorkflowService;

/**
 * PENGUJIAN FEATURE: ARTICLE WORKFLOW (ALUR KERJA EDITORIAL)
 * Mensimulasikan siklus lengkap perpindahan dokumen dari Writer -> Editor -> Admin (Redaktur).
 * FT-AL: FEATURE TEST AUDIT LOG
 */

// [BB-FT-AL-001]
test('[BB-FT-AL-001] workflow transition creates audit log entry', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::FinalReview->value,
        'status' => 'draft',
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
    expect($audit->old_values['workflow_status'])->toBe(WorkflowStatus::FinalReview->value);
    expect($audit->new_values['workflow_status'])->toBe(WorkflowStatus::Published->value);
    expect($audit->from_status)->toBe(WorkflowStatus::FinalReview->value);
    expect($audit->to_status)->toBe(WorkflowStatus::Published->value);
    expect($audit->reason)->toBeNull();
});
