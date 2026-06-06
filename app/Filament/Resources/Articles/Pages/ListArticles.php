<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListArticles extends ListRecords
{
    protected static string $resource = ArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    /**
     * Apply role-based visibility scope to the query.
     * Ensures users only see articles they're authorized to view based on their role and article status.
     */
    public function getTableQuery(): ?\Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getTableQuery();

        // Apply visibility scope to filter articles by role and status
        if (auth()->check()) {
            $query = $query->visibleToUser(auth()->user());
        }

        return $query;
    }
}