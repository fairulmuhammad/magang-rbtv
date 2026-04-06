<?php

namespace App\Filament\Resources\Articles\Tables;

use App\Enums\WorkflowStatus;
use App\Services\ArticleWorkflowService;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Gate;

class ArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('featured_image_url')
                    ->label('Image')
                    ->disk('public')
                    ->getStateUsing(function ($record) {
                        $path = $record->getRawOriginal('featured_image_url');

                        if (empty($path) || str_starts_with($path, 'http')) {
                            return $path;
                        }

                        return str_starts_with($path, 'storage/') ? substr($path, 8) : $path;
                    })
                    ->circular()
                    ->size(50),

                \Filament\Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                \Filament\Tables\Columns\TextColumn::make('category.name')
                    ->badge()
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('user.name')
                    ->label('Author')
                    ->sortable()
                    ->toggleable(),

                \Filament\Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'published' => 'success',
                        'archived' => 'danger',
                    })
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('published_at')
                    ->label('Published')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),

                \Filament\Tables\Columns\IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean()
                    ->sortable()
                    ->toggleable(),

                \Filament\Tables\Columns\IconColumn::make('is_popular')
                    ->label('Popular')
                    ->boolean()
                    ->sortable()
                    ->toggleable(),

                \Filament\Tables\Columns\TextColumn::make('display_priority')
                    ->label('Priority')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),

                \Filament\Tables\Columns\TextColumn::make('views_count')
                    ->label('Views')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),

                \Filament\Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ]),

                \Filament\Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'name'),

                \Filament\Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Featured Articles')
                    ->placeholder('All articles')
                    ->trueLabel('Featured only')
                    ->falseLabel('Non-featured only'),

                \Filament\Tables\Filters\TernaryFilter::make('is_popular')
                    ->label('Popular Articles')
                    ->placeholder('All articles')
                    ->trueLabel('Popular only')
                    ->falseLabel('Non-popular only'),

                \Filament\Tables\Filters\Filter::make('published_at')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('published_from'),
                        \Filament\Forms\Components\DatePicker::make('published_until'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['published_from'], fn ($query) => $query->whereDate('published_at', '>=', $data['published_from']))
                            ->when($data['published_until'], fn ($query) => $query->whereDate('published_at', '<=', $data['published_until']));
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('publish')
                        ->label('Publish Selected')
                        ->icon('heroicon-o-eye')
                        ->requiresConfirmation()
                        ->authorize(fn () => Gate::allows('publish-articles'))
                        ->action(function ($records) {
                            $workflowService = app(ArticleWorkflowService::class);
                            $actor = auth()->user();

                            if (!$actor) {
                                return;
                            }

                            foreach ($records as $record) {
                                $workflowService->transition($record, WorkflowStatus::Published, $actor);
                            }
                        })
                        ->color('success'),
                    BulkAction::make('feature')
                        ->label('Mark as Featured')
                        ->icon('heroicon-o-star')
                        ->action(fn ($records) => $records->each->update(['is_featured' => true]))
                        ->color('warning'),
                    BulkAction::make('unfeature')
                        ->label('Remove from Featured')
                        ->icon('heroicon-o-star')
                        ->action(fn ($records) => $records->each->update(['is_featured' => false]))
                        ->color('gray'),
                    BulkAction::make('mark_popular')
                        ->label('Mark as Popular')
                        ->icon('heroicon-o-fire')
                        ->action(fn ($records) => $records->each->update(['is_popular' => true]))
                        ->color('danger'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
