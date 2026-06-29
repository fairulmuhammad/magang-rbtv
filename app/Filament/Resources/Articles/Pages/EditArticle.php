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
                ->label(__('save_draft'))
                ->submit('save')
                ->keyBindings(['mod+s'])
                ->visible(fn (): bool => in_array($status, [WorkflowStatus::Draft->value, WorkflowStatus::RevisionRequested->value], true) && $isWriterOwner()),

            Action::make('submitToEditor')
                ->label(fn (): string => $status === WorkflowStatus::RevisionRequested->value ? __('submit_revised') : __('submit_to_editor'))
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
                        ->title($workflowStatus === WorkflowStatus::Revised ? __('revised_resubmitted') : __('article_submitted_editor'))
                        ->send();

                    $this->redirect(static::getResource()::getUrl('index'));
                }),

            // Editor actions
            Action::make('startReview')
                ->label(__('start_review'))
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
                        ->title(__('review_started'))
                        ->send();

                    $this->redirect(static::getResource()::getUrl('index'));
                }),

            Action::make('requestRevisions')
                ->label(__('request_revisions'))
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
                            ->title(__('revision_notes_required'))
                            ->body(__('revision_notes_required_body'))
                            ->send();

                        return;
                    }

                    app(ArticleWorkflowService::class)->transition($this->getRecord(), WorkflowStatus::RevisionRequested, $actor, $revisionNotes);

                    Notification::make()
                        ->success()
                        ->title(__('revision_request_sent'))
                        ->send();

                    $this->redirect(static::getResource()::getUrl('index'));
                }),

            Action::make('approveByEditor')
                ->label(__('approve_send_redaktur'))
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
                        ->title(__('article_approved_supervisor'))
                        ->send();

                    $this->redirect(static::getResource()::getUrl('index'));
                }),

            // Admin actions
            Action::make('sendToRedaktur')
                ->label(__('send_to_final_review'))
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
                        ->title(__('article_sent_final_review'))
                        ->send();

                    $this->redirect(static::getResource()::getUrl('index'));
                }),

            Action::make('publish')
                ->label(__('publish'))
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
                        ->title(__('article_published'))
                        ->send();

                    $this->redirect(static::getResource()::getUrl('index'));
                }),

            Action::make('archive')
                ->label(__('archive'))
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
                        ->title(__('article_archived'))
                        ->send();

                    $this->redirect(static::getResource()::getUrl('index'));
                }),

            Action::make('returnToDraft')
                ->label(__('return_to_draft'))
                ->color('danger')
                ->requiresConfirmation()
                ->form([
                    \Filament\Forms\Components\Textarea::make('return_reason')
                        ->label(__('reason_return_draft'))
                        ->required()
                        ->minLength(10)
                        ->rows(4),
                ])
                ->visible(false)
                ->action(function (array $data): void {
                    $actor = auth()->user();
                    if (!$actor) {
                        return;
                    }

                    $reason = trim((string) ($data['return_reason'] ?? '')) ?: null;

                    app(ArticleWorkflowService::class)->transition($this->getRecord(), WorkflowStatus::Draft, $actor, $reason);

                    Notification::make()
                        ->success()
                        ->title(__('article_returned_draft'))
                        ->body(__('article_returned_draft_body'))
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
