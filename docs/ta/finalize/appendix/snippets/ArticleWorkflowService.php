<?php

namespace App\Services;

use App\Enums\WorkflowStatus;
use App\Filament\Resources\Articles\ArticleResource;
use App\Models\Article;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Collection;

class ArticleWorkflowService
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function transition(Article $article, WorkflowStatus $to, User $actor, ?string $revisionNotes = null): Article
    {
        $policyAbility = match ($to) {
            WorkflowStatus::Submitted => 'submit',
            WorkflowStatus::UnderReview => 'startReview',
            WorkflowStatus::RevisionRequested => 'requestRevisions',
            WorkflowStatus::ApprovedByEditor => 'approveByEditor',
            WorkflowStatus::Revised => 'submitRevised',
            WorkflowStatus::FinalReview => 'sendToRedaktur',
            WorkflowStatus::Published => 'publish',
            WorkflowStatus::Archived => 'archive',
            WorkflowStatus::Reviewed => 'review',
            WorkflowStatus::Revisions => 'revisions',
            WorkflowStatus::Approved => 'approve',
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
            'revision_notes' => $article->revision_notes,
        ];

        $article->workflow_status = $to->value;

        if ($to === WorkflowStatus::Submitted) {
            $article->submitted_at = now();
        }

        if ($to === WorkflowStatus::UnderReview) {
            $article->reviewed_at = now();
            $article->reviewed_by = $actor->id;
        }

        if ($to === WorkflowStatus::RevisionRequested) {
            if ($revisionNotes) {
                $article->revision_notes = $revisionNotes;
                $article->revision_notes_updated_at = now();
            }
        }

        if ($to === WorkflowStatus::ApprovedByEditor) {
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

        if ($to === WorkflowStatus::Draft || $to === WorkflowStatus::RevisionRequested || $to === WorkflowStatus::Revised) {
            $article->status = WorkflowStatus::Draft->value;
        }

        $article->save();

        $this->sendWorkflowNotification($article, $to, $actor);

        $auditLog = $this->auditLogService->log(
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

        $auditLog->update([
            'from_status' => $oldValues['workflow_status'] ?? $oldValues['status'],
            'to_status' => $to->value,
            'reason' => $revisionNotes,
        ]);

        return $article;
    }
}
