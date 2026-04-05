<?php

namespace App\Services;

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;

class ArticleWorkflowService
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function transition(Article $article, WorkflowStatus $to, User $actor): Article
    {
        $policyAbility = match ($to) {
            WorkflowStatus::Submitted => 'submit',
            WorkflowStatus::Reviewed => 'review',
            WorkflowStatus::Approved => 'approve',
            WorkflowStatus::Revisions => 'revisions',
            WorkflowStatus::Published => 'publish',
            WorkflowStatus::Archived => 'archive',
            default => 'update',
        };

        if (!$actor->can($policyAbility, $article)) {
            throw new AuthorizationException('Unauthorized workflow transition.');
        }

        $oldValues = [
            'status' => $article->status,
            'workflow_status' => $article->workflow_status,
            'submitted_at' => $article->submitted_at,
            'reviewed_at' => $article->reviewed_at,
            'approved_at' => $article->approved_at,
            'reviewed_by' => $article->reviewed_by,
            'approved_by' => $article->approved_by,
            'published_at' => $article->published_at,
        ];

        $article->workflow_status = $to->value;

        if ($to === WorkflowStatus::Submitted) {
            $article->submitted_at = now();
        }

        if ($to === WorkflowStatus::Reviewed) {
            $article->reviewed_at = now();
            $article->reviewed_by = $actor->id;
        }

        if ($to === WorkflowStatus::Approved) {
            $article->approved_at = now();
            $article->approved_by = $actor->id;
        }

        if ($to === WorkflowStatus::Published) {
            $article->status = WorkflowStatus::Published->value;
            $article->published_at = now();
        }

        if ($to === WorkflowStatus::Archived) {
            $article->status = WorkflowStatus::Archived->value;
        }

        if ($to === WorkflowStatus::Draft || $to === WorkflowStatus::Revisions) {
            $article->status = WorkflowStatus::Draft->value;
        }

        $article->save();

        $this->auditLogService->log(
            $actor->id,
            'article.workflow.transition',
            $article,
            $oldValues,
            [
                'status' => $article->status,
                'workflow_status' => $article->workflow_status,
                'submitted_at' => $article->submitted_at,
                'reviewed_at' => $article->reviewed_at,
                'approved_at' => $article->approved_at,
                'reviewed_by' => $article->reviewed_by,
                'approved_by' => $article->approved_by,
                'published_at' => $article->published_at,
            ]
        );

        return $article;
    }
}
