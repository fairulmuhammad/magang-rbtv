<?php

namespace App\Filament\Resources\Articles\Tables;

use App\Enums\WorkflowStatus;
use App\Services\ArticleWorkflowService;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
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

                \Filament\Tables\Columns\TextColumn::make('workflow_status')
                    ->label('Workflow Status')
                    ->badge()
                    ->formatStateUsing(function ($state) {
                        try {
                            return WorkflowStatus::from($state)->label();
                        } catch (\ValueError) {
                            return ucfirst($state);
                        }
                    })
                    ->color(function ($state) {
                        try {
                            return WorkflowStatus::from($state)->color();
                        } catch (\ValueError) {
                            return 'gray';
                        }
                    })
                    ->icon(function ($state) {
                        try {
                            return WorkflowStatus::from($state)->icon();
                        } catch (\ValueError) {
                            return 'heroicon-o-document-text';
                        }
                    })
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'published' => 'success',
                        'archived' => 'danger',
                    })
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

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
                \Filament\Tables\Filters\SelectFilter::make('queue_preset')
                    ->label('Queue Preset')
                    ->options([
                        'writer_queue' => 'Writer Queue',
                        'supervisor_queue' => 'Supervisor Queue',
                        'redaktur_queue' => 'Redaktur Queue',
                    ])
                    ->query(function ($query, array $data) {
                        return match ($data['value'] ?? null) {
                            'writer_queue' => $query->whereIn('workflow_status', [
                                WorkflowStatus::Draft->value,
                                WorkflowStatus::RevisionRequested->value,
                                WorkflowStatus::Revised->value,
                            ]),
                            'supervisor_queue' => $query->whereIn('workflow_status', [
                                WorkflowStatus::Submitted->value,
                                WorkflowStatus::Revised->value,
                                WorkflowStatus::UnderReview->value,
                            ]),
                            'redaktur_queue' => $query->whereIn('workflow_status', [
                                WorkflowStatus::ApprovedByEditor->value,
                                WorkflowStatus::FinalReview->value,
                            ]),
                            default => $query,
                        };
                    }),

                \Filament\Tables\Filters\SelectFilter::make('workflow_status')
                    ->label('Workflow Status')
                    ->options(WorkflowStatus::options()),

                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ])
                    ->hidden(),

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
                Action::make('submit')
                    ->label('Submit to Supervisor')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('info')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => auth()->user()?->can('submit', $record))
                    ->action(function ($record): void {
                        $actor = auth()->user();

                        if (!$actor) {
                            return;
                        }

                        app(ArticleWorkflowService::class)->transition($record, WorkflowStatus::Submitted, $actor);

                        Notification::make()
                            ->title('Article submitted to Supervisor')
                            ->success()
                            ->send();
                    }),

                Action::make('startReview')
                    ->label('Start Review')
                    ->icon('heroicon-o-eye')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => auth()->user()?->can('startReview', $record) && in_array($record->workflow_status, [WorkflowStatus::Submitted->value, WorkflowStatus::Revised->value], true))
                    ->action(function ($record): void {
                        $actor = auth()->user();

                        if (!$actor) {
                            return;
                        }

                        app(ArticleWorkflowService::class)->transition($record, WorkflowStatus::UnderReview, $actor);

                        Notification::make()
                            ->title('Review started')
                            ->success()
                            ->send();
                    }),

                Action::make('requestRevisions')
                    ->label('Request Revisions')
                    ->icon('heroicon-o-exclamation-circle')
                    ->color('warning')
                    ->form([
                        \Filament\Forms\Components\Textarea::make('revision_notes')
                            ->label('Feedback to Writer')
                            ->required()
                            ->minLength(10)
                            ->placeholder('Explain what needs to be revised...')
                            ->rows(6)
                            ->helperText('Be specific and constructive. The writer will see this message.'),
                    ])
                    ->visible(fn ($record) => auth()->user()?->can('requestRevisions', $record) && $record->workflow_status === 'under_review')
                    ->action(function ($record, array $data): void {
                        $actor = auth()->user();

                        if (!$actor) {
                            return;
                        }

                        app(ArticleWorkflowService::class)->transition(
                            $record,
                            WorkflowStatus::RevisionRequested,
                            $actor,
                            $data['revision_notes']
                        );

                        Notification::make()
                            ->title('Revision request sent with feedback')
                            ->success()
                            ->send();
                    }),

                Action::make('approveByEditor')
                    ->label('Approve & Send to Redaktur')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => auth()->user()?->can('approveByEditor', $record) && $record->workflow_status === 'under_review')
                    ->action(function ($record): void {
                        $actor = auth()->user();

                        if (!$actor) {
                            return;
                        }

                        app(ArticleWorkflowService::class)->transition($record, WorkflowStatus::ApprovedByEditor, $actor);

                        Notification::make()
                            ->title('Article approved by Supervisor')
                            ->success()
                            ->send();
                    }),

                Action::make('sendToRedaktur')
                    ->label('Send to Final Review')
                    ->icon('heroicon-o-document-check')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => auth()->user()?->can('sendToRedaktur', $record) && $record->workflow_status === 'approved_by_editor')
                    ->action(function ($record): void {
                        $actor = auth()->user();

                        if (!$actor) {
                            return;
                        }

                        app(ArticleWorkflowService::class)->transition($record, WorkflowStatus::FinalReview, $actor);

                        Notification::make()
                            ->title('Article sent to Redaktur for final review')
                            ->success()
                            ->send();
                    }),

                Action::make('returnToDraft')
                    ->label('Return to Draft')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->form([
                        \Filament\Forms\Components\Textarea::make('return_reason')
                            ->label('Reason for returning to Draft')
                            ->required()
                            ->minLength(10)
                            ->rows(4),
                    ])
                    ->visible(fn ($record) => auth()->user()?->can('returnToDraft', $record) && in_array($record->workflow_status ?? $record->status, [WorkflowStatus::FinalReview->value, WorkflowStatus::UnderReview->value, WorkflowStatus::ApprovedByEditor->value], true))
                    ->action(function ($record, array $data): void {
                        $actor = auth()->user();

                        if (!$actor) {
                            return;
                        }

                        $reason = trim((string) ($data['return_reason'] ?? '')) ?: null;

                        app(ArticleWorkflowService::class)->transition($record, WorkflowStatus::Draft, $actor, $reason);

                        Notification::make()
                            ->title('Article returned to Draft')
                            ->success()
                            ->send();
                    }),

                Action::make('publish')
                    ->label('Publish')
                    ->icon('heroicon-o-rocket-launch')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => auth()->user()?->can('publish', $record) && $record->workflow_status === 'final_review')
                    ->action(function ($record): void {
                        $actor = auth()->user();

                        if (!$actor) {
                            return;
                        }

                        app(ArticleWorkflowService::class)->transition($record, WorkflowStatus::Published, $actor);

                        Notification::make()
                            ->title('Article published')
                            ->success()
                            ->send();
                    }),

                Action::make('archive')
                    ->label('Archive')
                    ->icon('heroicon-o-archive-box')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => auth()->user()?->can('archive', $record) && ($record->workflow_status ?? $record->status) !== WorkflowStatus::Archived->value)
                    ->action(function ($record): void {
                        $actor = auth()->user();

                        if (!$actor) {
                            return;
                        }

                        app(ArticleWorkflowService::class)->transition($record, WorkflowStatus::Archived, $actor);

                        Notification::make()
                            ->title('Article archived')
                            ->success()
                            ->send();
                    }),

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
