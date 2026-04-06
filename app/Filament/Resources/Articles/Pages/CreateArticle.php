<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateArticle extends CreateRecord
{
    protected static string $resource = ArticleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Ensure user_id is set to the current authenticated user
        $data['user_id'] = Auth::id();

        return $data;
    }

    protected function afterCreate(): void
    {
        $actor = Auth::user();

        if (!$actor || !$actor->isWriter()) {
            return;
        }

        $recipients = User::query()
            ->whereIn('role', ['admin', 'editor'])
            ->get();

        if ($recipients->isEmpty()) {
            return;
        }

        Notification::make()
            ->title('Artikel baru dari writer')
            ->body("{$actor->name} membuat draft: {$this->record->title}")
            ->actions([
                Action::make('review')
                    ->label('Review sekarang')
                    ->url(ArticleResource::getUrl('edit', ['record' => $this->record]))
                    ->markAsRead(),
            ])
            ->sendToDatabase($recipients);
    }
}
