<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Enums\WorkflowStatus;
use App\Filament\Resources\Articles\ArticleResource;
use App\Services\ArticleWorkflowService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateArticle extends CreateRecord
{
    protected static string $resource = ArticleResource::class;

    protected bool $submitAfterCreate = false;

    /**
     * @return array<Action>
     */
    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Save Draft'),
            Action::make('submitToEditor')
                ->label('Submit to Editor')
                ->color('info')
                ->action('createAndSubmit'),
            $this->getCancelFormAction(),
        ];
    }

    public function createAndSubmit(): void
    {
        $this->submitAfterCreate = true;

        $this->create();
    }

    protected function afterCreate(): void
    {
        if (!$this->submitAfterCreate) {
            return;
        }

        $actor = Auth::user();

        if (!$actor) {
            return;
        }

        app(ArticleWorkflowService::class)->transition($this->getRecord(), WorkflowStatus::Submitted, $actor);

        Notification::make()
            ->success()
            ->title('Article submitted to editor')
            ->send();

        $this->submitAfterCreate = false;
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Ensure user_id is set to the current authenticated user
        $data['user_id'] = Auth::id();
        $data['status'] = 'draft';

        return $data;
    }
}
