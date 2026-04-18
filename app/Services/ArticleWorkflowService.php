<?php

namespace App\Services;

use App\Enums\WorkflowStatus;
use App\Filament\Resources\Articles\ArticleResource;
use App\Models\Article;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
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

        $this->sendWorkflowNotification($article, $to, $actor);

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

    private function sendWorkflowNotification(Article $article, WorkflowStatus $to, User $actor): void
    {
        $author = $article->user;

        $reviewers = User::query()
            ->whereKeyNot($actor->id)
            ->where(function ($query): void {
                $query->whereIn('role', ['admin', 'editor'])
                    ->orWhereHas('roles', function ($rolesQuery): void {
                        $rolesQuery->whereIn('name', ['admin', 'editor']);
                    });
            })
            ->get();

        $notification = Notification::make()->icon('heroicon-o-bell-alert');

        if ($to === WorkflowStatus::Submitted) {
            if ($reviewers->isEmpty()) {
                return;
            }

            $notification
                ->title('Article submitted for review')
                ->body("{$actor->name} submitted: {$article->title}")
                ->actions([
                    Action::make('review')
                        ->label('Review article')
                        ->url(ArticleResource::getUrl('edit', ['record' => $article])),
                ])
                ->sendToDatabase($reviewers);

            return;
        }

        if (!$author || $author->is($actor)) {
            return;
        }

        if ($to === WorkflowStatus::Revisions) {
            $notification
                ->title('Revision requested')
                ->body("{$actor->name} requested revisions for: {$article->title}")
                ->actions([
                    Action::make('open')
                        ->label('Update article')
                        ->url(ArticleResource::getUrl('edit', ['record' => $article])),
                ])
                ->sendToDatabase($author);

            return;
        }

        if ($to === WorkflowStatus::Approved) {
            $notification
                ->title('Article approved')
                ->body("{$actor->name} approved: {$article->title}")
                ->actions([
                    Action::make('open')
                        ->label('View article')
                        ->url(ArticleResource::getUrl('edit', ['record' => $article])),
                ])
                ->sendToDatabase($author);

            return;
        }

        if ($to === WorkflowStatus::Published) {
            $notification
                ->title('Article published')
                ->body("{$actor->name} published: {$article->title}")
                ->actions([
                    Action::make('open')
                        ->label('View article')
                        ->url(ArticleResource::getUrl('edit', ['record' => $article])),
                ])
                ->sendToDatabase($author);
        }
    }
}
