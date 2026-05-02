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

    protected string $view = 'filament.articles.edit-article';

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

        return [
            Action::make('saveDraft')
                ->label('Save Draft')
                ->submit('save')
                ->keyBindings(['mod+s']),
            Action::make('submitToEditor')
                ->label(fn (): string => $record?->workflow_status === WorkflowStatus::RevisionRequested->value ? 'Submit Revised' : 'Submit to Editor')
                ->color('info')
                ->visible(fn (): bool => auth()->user()?->can(
                    $record?->workflow_status === WorkflowStatus::RevisionRequested->value ? 'submitRevised' : 'submit',
                    $this->getRecord()
                ) ?? false)
                ->action(function (): void {
                    $this->save(shouldRedirect: false, shouldSendSavedNotification: false);

                    $actor = auth()->user();

                    if (!$actor) {
                        return;
                    }

                    $workflowStatus = $this->getRecord()?->workflow_status === WorkflowStatus::RevisionRequested->value
                        ? WorkflowStatus::Revised
                        : WorkflowStatus::Submitted;

                    app(ArticleWorkflowService::class)->transition($this->getRecord(), $workflowStatus, $actor);

                    Notification::make()
                        ->success()
                        ->title($workflowStatus === WorkflowStatus::Revised ? 'Revised article resubmitted' : 'Article submitted to editor')
                        ->send();

                    $this->redirect(static::getResource()::getUrl('index'));
                }),
            Action::make('startReview')
                ->label('Start Review')
                ->color('warning')
                ->requiresConfirmation()
                ->visible(fn (): bool => auth()->user()?->can('startReview', $this->getRecord()) && $this->getRecord()?->workflow_status === WorkflowStatus::Submitted->value)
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
                ->visible(fn (): bool => auth()->user()?->can('requestRevisions', $this->getRecord())
                    && in_array($this->getRecord()?->workflow_status, [WorkflowStatus::UnderReview->value, WorkflowStatus::Revised->value], true))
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
                ->visible(fn (): bool => auth()->user()?->can('approveByEditor', $this->getRecord())
                    && in_array($this->getRecord()?->workflow_status, [WorkflowStatus::UnderReview->value, WorkflowStatus::Revised->value], true))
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
            Action::make('sendToRedaktur')
                ->label('Send to Final Review')
                ->color('warning')
                ->requiresConfirmation()
                ->visible(fn (): bool => auth()->user()?->can('sendToRedaktur', $this->getRecord()) && $this->getRecord()?->workflow_status === WorkflowStatus::ApprovedByEditor->value)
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
                ->visible(fn (): bool => auth()->user()?->can('publish', $this->getRecord()) && $this->getRecord()?->workflow_status === WorkflowStatus::FinalReview->value)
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
