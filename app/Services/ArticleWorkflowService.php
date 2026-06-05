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
        // Map new workflow states to policy abilities
        $policyAbility = match ($to) {
            WorkflowStatus::Submitted => 'submit',
            WorkflowStatus::UnderReview => 'startReview',
            WorkflowStatus::RevisionRequested => 'requestRevisions',
            WorkflowStatus::ApprovedByEditor => 'approveByEditor',
            WorkflowStatus::Revised => 'submitRevised',
            WorkflowStatus::FinalReview => 'sendToRedaktur',
            WorkflowStatus::Published => 'publish',
            WorkflowStatus::Archived => 'archive',
            // Legacy fallback for old states (removed unsupported enum cases)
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

        // Track submission timestamp
        if ($to === WorkflowStatus::Submitted) {
            $article->submitted_at = now();
        }

        // Track review initiation
        if ($to === WorkflowStatus::UnderReview) {
            $article->reviewed_at = now();
            $article->reviewed_by = $actor->id;
        }

        // Track revision request with notes
        if ($to === WorkflowStatus::RevisionRequested) {
            if ($revisionNotes) {
                $article->revision_notes = $revisionNotes;
                $article->revision_notes_updated_at = now();
            }
        }

        // Track approval (for new states)
        if ($to === WorkflowStatus::ApprovedByEditor) {
            $article->approved_at = now();
            $article->approved_by = $actor->id;
        }

        // Track publication
        if ($to === WorkflowStatus::Published) {
            $article->status = WorkflowStatus::Published->value;
            $article->published_at = now();
        }

        // Track archival
        if ($to === WorkflowStatus::Archived) {
            $article->status = WorkflowStatus::Archived->value;
        }

        // Maintain draft state for work-in-progress
        if ($to === WorkflowStatus::Draft || $to === WorkflowStatus::RevisionRequested || $to === WorkflowStatus::Revised) {
            $article->status = WorkflowStatus::Draft->value;
        }

        // If a transition back to Draft includes a reason, persist it as revision notes
        if ($to === WorkflowStatus::Draft && $revisionNotes) {
            $article->revision_notes = $revisionNotes;
            $article->revision_notes_updated_at = now();
        }

        $article->save();

        $this->sendWorkflowNotification($article, $to, $actor);

        // Create audit log with workflow-specific fields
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

        // Update with workflow-specific fields
        $auditLog->update([
            'from_status' => $oldValues['workflow_status'] ?? $oldValues['status'],
            'to_status' => $to->value,
            'reason' => $revisionNotes, // Store revision notes as reason
        ]);

        return $article;
    }

    private function sendWorkflowNotification(Article $article, WorkflowStatus $to, User $actor): void
    {
        $author = $article->user;

        // Phase 5: notify the active editorial audience on each explicit transition,
        // while keeping draft/autosave noise out of the inbox.
        // Get Supervisors (editors) and Redaktur (admins)
        $supervisorsAndRedaktur = User::query()
            ->whereKeyNot($actor->id)
            ->where(function ($query): void {
                $query->whereIn('role', ['admin', 'editor'])
                    ->orWhereHas('roles', function ($rolesQuery): void {
                        $rolesQuery->whereIn('name', ['admin', 'editor']);
                    });
            })
            ->get();

        $notification = Notification::make()->icon('heroicon-o-bell-alert');

        // Writer submits to Supervisor
        if ($to === WorkflowStatus::Submitted) {
            if ($supervisorsAndRedaktur->isEmpty()) {
                return;
            }

            $notification
                ->title('📧 Article submitted for review')
                ->body("{$actor->name} submitted: {$article->title}")
                ->actions([
                    Action::make('review')
                        ->label('Review')
                        ->url(ArticleResource::getUrl('edit', ['record' => $article])),
                ])
                ->sendToDatabase($supervisorsAndRedaktur);

            return;
        }

        if (!$author || $author->is($actor)) {
            return;
        }

        // If article was returned to Draft explicitly, notify the author with the provided reason
        if ($to === WorkflowStatus::Draft) {
            $notificationBody = "{$actor->name} returned your article to Draft: {$article->title}";

            if ($article->revision_notes) {
                $notificationBody .= "\n\nReason: " . substr($article->revision_notes, 0, 500);
            }

            $notification
                ->title('↩️ Article returned to Draft')
                ->body($notificationBody)
                ->actions([
                    Action::make('edit')
                        ->label('Edit article')
                        ->url(ArticleResource::getUrl('edit', ['record' => $article])),
                ])
                ->sendToDatabase($author);

            return;
        }

        // Supervisor requests revisions from Writer
        if ($to === WorkflowStatus::RevisionRequested) {
            $notificationBody = "{$actor->name} requested revisions for: {$article->title}";
            
            if ($article->revision_notes) {
                $notificationBody .= "\n\nFeedback: " . substr($article->revision_notes, 0, 150);
                if (strlen($article->revision_notes) > 150) {
                    $notificationBody .= '...';
                }
            }

            $notification
                ->title('✏️ Revision requested')
                ->body($notificationBody)
                ->actions([
                    Action::make('open')
                        ->label('Update article')
                        ->url(ArticleResource::getUrl('edit', ['record' => $article])),
                ])
                ->sendToDatabase($author);

            return;
        }

        // Writer resubmits after revisions
        if ($to === WorkflowStatus::Revised) {
            if ($supervisorsAndRedaktur->isEmpty()) {
                return;
            }

            $notification
                ->title('🔄 Article revised and resubmitted')
                ->body("{$actor->name} resubmitted revised article: {$article->title}")
                ->actions([
                    Action::make('review')
                        ->label('Review')
                        ->url(ArticleResource::getUrl('edit', ['record' => $article])),
                ])
                ->sendToDatabase($supervisorsAndRedaktur);

            return;
        }

        // Supervisor approves and sends to Redaktur
        if ($to === WorkflowStatus::ApprovedByEditor) {
            if ($supervisorsAndRedaktur->isNotEmpty()) {
                $notification
                    ->title('✅ Article approved by Supervisor')
                    ->body("{$actor->name} approved: {$article->title}")
                    ->actions([
                        Action::make('open')
                            ->label('Review')
                            ->url(ArticleResource::getUrl('edit', ['record' => $article])),
                    ])
                    ->sendToDatabase($supervisorsAndRedaktur);
            }

            // Notify author that their article was approved
            $notification
                ->title('✅ Article approved by Supervisor')
                ->body("{$actor->name} approved your article: {$article->title}")
                ->actions([
                    Action::make('open')
                        ->label('View')
                        ->url(ArticleResource::getUrl('edit', ['record' => $article])),
                ])
                ->sendToDatabase($author);

            return;
        }

        // Supervisor sends to Redaktur for final decision
        if ($to === WorkflowStatus::FinalReview) {
            // Get only Redaktur (admins)
            $redakturs = User::query()
                ->whereKeyNot($actor->id)
                ->where(function ($query): void {
                    $query->where('role', 'admin')
                        ->orWhereHas('roles', function ($rolesQuery): void {
                            $rolesQuery->where('name', 'admin');
                        });
                })
                ->get();

            if ($redakturs->isEmpty()) {
                return;
            }

            $notification
                ->title('📋 Article in final review')
                ->body("{$actor->name} sent for final review: {$article->title}")
                ->actions([
                    Action::make('open')
                        ->label('Review')
                        ->url(ArticleResource::getUrl('edit', ['record' => $article])),
                ])
                ->sendToDatabase($redakturs);

            return;
        }

        // Redaktur publishes article
        if ($to === WorkflowStatus::Published) {
            $recipients = $this->authorAndEditors($article, $actor, $supervisorsAndRedaktur);

            $notification
                ->title('🚀 Article published')
                ->body("{$actor->name} published: {$article->title}")
                ->actions([
                    Action::make('open')
                        ->label('View')
                        ->url(ArticleResource::getUrl('edit', ['record' => $article])),
                ])
                ->sendToDatabase($recipients);
        }

        // Archive notification
        if ($to === WorkflowStatus::Archived) {
            $recipients = $this->authorAndEditors($article, $actor, $supervisorsAndRedaktur);

            $notification
                ->title('📦 Article archived')
                ->body("{$actor->name} archived: {$article->title}")
                ->sendToDatabase($recipients);
        }
    }

    /**
     * @return Collection<int, User>
     */
    private function authorAndEditors(Article $article, User $actor, Collection $editors): Collection
    {
        $recipients = collect([$article->user])
            ->filter()
            ->reject(fn (User $user): bool => $user->is($actor))
            ->merge($editors)
            ->unique('id')
            ->values();

        return $recipients;
    }
}
