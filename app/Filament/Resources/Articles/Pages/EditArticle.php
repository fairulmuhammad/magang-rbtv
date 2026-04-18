<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Enums\WorkflowStatus;
use App\Filament\Resources\Articles\ArticleResource;
use App\Services\ArticleWorkflowService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditArticle extends EditRecord
{
    protected static string $resource = ArticleResource::class;

    /**
     * @return array<Action>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('saveDraft')
                ->label('Save Draft')
                ->submit('save')
                ->keyBindings(['mod+s']),
            Action::make('submitToEditor')
                ->label('Submit to Editor')
                ->color('info')
                ->visible(fn (): bool => auth()->user()?->can('submit', $this->getRecord()) ?? false)
                ->action(function (): void {
                    $this->save(shouldRedirect: false, shouldSendSavedNotification: false);

                    $actor = auth()->user();

                    if (!$actor) {
                        return;
                    }

                    app(ArticleWorkflowService::class)->transition($this->getRecord(), WorkflowStatus::Submitted, $actor);

                    Notification::make()
                        ->success()
                        ->title('Article submitted to editor')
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
}
