<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Enums\WorkflowStatus;
use App\Filament\Resources\Articles\ArticleResource;
use App\Models\AuditLog;
use App\Services\ArticleWorkflowService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;

class EditArticle extends EditRecord
{
    protected static string $resource = ArticleResource::class;


    public function getTitle(): string
    {
        $article = $this->getRecord();
        $status = $article->getWorkflowStatusLabel();

        return $article->title . " — {$status}";
    }

    /**
     * Get audit logs for the current article (workflow transitions only).
     */
    public function getAuditLogs(): Collection
    {
        $article = $this->getRecord();

        return AuditLog::query()
            ->where('target_type', 'App\\Models\\Article')
            ->where('target_id', $article->id)
            ->where('action', 'article.workflow.transition')
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * @return array<Action>
     */
    protected function getFormActions(): array
    {
        $record = $this->getRecord();

        $user = auth()->user();

        $status = $record?->workflow_status;

        // Helper closures for role checks
        $isWriterOwner = fn (): bool => ($user?->isWriter() ?? false) && $record?->user_id === $user->id;
        $isEditor = fn (): bool => $user?->isEditor() ?? false;
        $isAdmin = fn (): bool => $user?->isAdmin() ?? false;

        return [
            // Writer actions
            Action::make('saveDraft')
                ->label('Save Draft')
                ->submit('save')
                ->keyBindings(['mod+s'])
                ->visible(fn (): bool => in_array($status, [WorkflowStatus::Draft->value, WorkflowStatus::RevisionRequested->value], true) && $isWriterOwner()),

            Action::make('submitToEditor')
                ->label(fn (): string => $status === WorkflowStatus::RevisionRequested->value ? 'Submit Revised' : 'Submit to Editor')
                ->color('info')
                ->visible(fn (): bool => in_array($status, [WorkflowStatus::Draft->value, WorkflowStatus::RevisionRequested->value], true) && $isWriterOwner())
                ->action(function (): void {
                    $this->save(shouldRedirect: false, shouldSendSavedNotification: false);

                    $actor = auth()->user();
                    if (!$actor) {
                        return;
                    }

                    $currentStatus = $this->getRecord()?->workflow_status;

                    $workflowStatus = $currentStatus === WorkflowStatus::RevisionRequested->value
                        ? WorkflowStatus::Revised
                        : WorkflowStatus::Submitted;

                    app(ArticleWorkflowService::class)->transition($this->getRecord(), $workflowStatus, $actor);

                    Notification::make()
                        ->success()
                        ->title($workflowStatus === WorkflowStatus::Revised ? 'Revised article resubmitted' : 'Article submitted to editor')
                        ->send();

                    $this->redirect(static::getResource()::getUrl('index'));
                }),

            // Editor actions
            Action::make('startReview')
                ->label('Start Review')
                ->color('warning')
                ->requiresConfirmation()
                ->visible(fn (): bool => $isEditor() && in_array($status, [WorkflowStatus::Submitted->value, WorkflowStatus::Revised->value], true))
                ->action(function (): void {
                    $actor = auth()->user();
                    if (!$actor) {
                        return;
                    }

                    app(ArticleWorkflowService::class)->transition($this->getRecord(), WorkflowStatus::UnderReview, $actor);

                    Notification::make()
                        ->success()
                        ->title('Review started')
                        ->send();

                    $this->redirect(static::getResource()::getUrl('index'));
                }),

            Action::make('requestRevisions')
                ->label('Request Revisions')
                ->color('warning')
                ->requiresConfirmation()
                ->visible(fn (): bool => $isEditor() && $status === WorkflowStatus::UnderReview->value)
                ->action(function (): void {
                    $actor = auth()->user();
                    if (!$actor) {
                        return;
                    }

                    $this->save(shouldRedirect: false, shouldSendSavedNotification: false);

                    $revisionNotes = trim((string) ($this->getRecord()->fresh()?->revision_notes ?? ''));

                    if (mb_strlen($revisionNotes) < 10) {
                        Notification::make()
                            ->danger()
                            ->title('Revision notes are required')
                            ->body('Please write at least 10 characters in Revision Notes before requesting revisions.')
                            ->send();

                        return;
                    }

                    app(ArticleWorkflowService::class)->transition($this->getRecord(), WorkflowStatus::RevisionRequested, $actor, $revisionNotes);

                    Notification::make()
                        ->success()
                        ->title('Revision request sent')
                        ->send();

                    $this->redirect(static::getResource()::getUrl('index'));
                }),

            Action::make('approveByEditor')
                ->label('Approve & Send to Redaktur')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn (): bool => $isEditor() && $status === WorkflowStatus::UnderReview->value)
                ->action(function (): void {
                    $actor = auth()->user();
                    if (!$actor) {
                        return;
                    }

                    app(ArticleWorkflowService::class)->transition($this->getRecord(), WorkflowStatus::ApprovedByEditor, $actor);

                    Notification::make()
                        ->success()
                        ->title('Article approved by Supervisor')
                        ->send();

                    $this->redirect(static::getResource()::getUrl('index'));
                }),

            // Admin actions
            Action::make('sendToRedaktur')
                ->label('Send to Final Review')
                ->color('warning')
                ->requiresConfirmation()
                ->visible(fn (): bool => $isAdmin() && $status === WorkflowStatus::ApprovedByEditor->value)
                ->action(function (): void {
                    $actor = auth()->user();
                    if (!$actor) {
                        return;
                    }

                    app(ArticleWorkflowService::class)->transition($this->getRecord(), WorkflowStatus::FinalReview, $actor);

                    Notification::make()
                        ->success()
                        ->title('Article sent to final review')
                        ->send();

                    $this->redirect(static::getResource()::getUrl('index'));
                }),

            Action::make('publish')
                ->label('Publish')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn (): bool => $isAdmin() && $status === WorkflowStatus::FinalReview->value)
                ->action(function (): void {
                    $actor = auth()->user();
                    if (!$actor) {
                        return;
                    }

                    app(ArticleWorkflowService::class)->transition($this->getRecord(), WorkflowStatus::Published, $actor);

                    Notification::make()
                        ->success()
                        ->title('Article published')
                        ->send();

                    $this->redirect(static::getResource()::getUrl('index'));
                }),

            Action::make('archive')
                ->label('Archive')
                ->color('danger')
                ->requiresConfirmation()
                ->visible(fn (): bool => $isAdmin() && $status !== WorkflowStatus::Archived->value)
                ->action(function (): void {
                    $actor = auth()->user();
                    if (!$actor) {
                        return;
                    }

                    app(ArticleWorkflowService::class)->transition($this->getRecord(), WorkflowStatus::Archived, $actor);

                    Notification::make()
                        ->success()
                        ->title('Article archived')
                        ->send();

                    $this->redirect(static::getResource()::getUrl('index'));
                }),

            Action::make('returnToDraft')
                ->label('Return to Draft')
                ->color('danger')
                ->requiresConfirmation()
                ->form([
                    \Filament\Forms\Components\Textarea::make('return_reason')
                        ->label('Reason for returning to Draft')
                        ->required()
                        ->minLength(10)
                        ->rows(4),
                ])
                ->visible(fn (): bool => $isAdmin() && in_array($status, [WorkflowStatus::FinalReview->value, WorkflowStatus::UnderReview->value, WorkflowStatus::ApprovedByEditor->value], true))
                ->action(function (array $data): void {
                    $actor = auth()->user();
                    if (!$actor) {
                        return;
                    }

                    $reason = trim((string) ($data['return_reason'] ?? '')) ?: null;

                    app(ArticleWorkflowService::class)->transition($this->getRecord(), WorkflowStatus::Draft, $actor, $reason);

                    Notification::make()
                        ->success()
                        ->title('Article returned to Draft')
                        ->body('The article has been moved back to Draft. The author has been notified.')
                        ->send();

                    $this->redirect(static::getResource()::getUrl('index'));
                }),

            // Cancel / default action
            $this->getCancelFormAction(),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    public function render(): View
    {
        return parent::render()
            ->with('auditLogs', $this->getAuditLogs());
    }
}
