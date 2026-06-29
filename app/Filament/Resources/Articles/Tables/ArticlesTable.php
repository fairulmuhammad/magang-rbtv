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
                    ->label(__('image'))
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
                    ->label(__('author'))
                    ->sortable()
                    ->toggleable(),

                \Filament\Tables\Columns\TextColumn::make('workflow_status')
                    ->label(__('workflow_status'))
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
                    ->label(__('published'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),

                \Filament\Tables\Columns\IconColumn::make('is_featured')
                    ->label(__('featured'))
                    ->boolean()
                    ->sortable()
                    ->toggleable(),

                \Filament\Tables\Columns\IconColumn::make('is_popular')
                    ->label(__('popular'))
                    ->boolean()
                    ->sortable()
                    ->toggleable(),

                \Filament\Tables\Columns\TextColumn::make('display_priority')
                    ->label(__('priority'))
                    ->numeric()
                    ->sortable()
                    ->toggleable(),

                \Filament\Tables\Columns\TextColumn::make('views_count')
                    ->label(__('views'))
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
                    ->label(__('queue_preset'))
                    ->options([
                        'writer_queue' => __('writer_queue'),
                        'supervisor_queue' => __('supervisor_queue'),
                        'redaktur_queue' => __('redaktur_queue'),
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
                    ->label(__('workflow_status'))
                    ->options(WorkflowStatus::options()),

                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => __('draft'),
                        'published' => __('published'),
                        'archived' => __('archived'),
                    ])
                    ->hidden(),

                \Filament\Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'name'),

                \Filament\Tables\Filters\TernaryFilter::make('is_featured')
                    ->label(__('featured_articles'))
                    ->placeholder(__('all_articles'))
                    ->trueLabel(__('featured_only'))
                    ->falseLabel(__('non_featured_only')),

                \Filament\Tables\Filters\TernaryFilter::make('is_popular')
                    ->label(__('popular_articles'))
                    ->placeholder(__('all_articles'))
                    ->trueLabel(__('popular_only'))
                    ->falseLabel(__('non_popular_only')),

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
                    ->label(__('submit_to_supervisor'))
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
                            ->title(__('article_submitted_supervisor'))
                            ->success()
                            ->send();
                    }),

                Action::make('startReview')
                    ->label(__('start_review'))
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
                            ->title(__('review_started'))
                            ->success()
                            ->send();
                    }),

                Action::make('requestRevisions')
                    ->label(__('request_revisions'))
                    ->icon('heroicon-o-exclamation-circle')
                    ->color('warning')
                    ->form([
                        \Filament\Forms\Components\Textarea::make('revision_notes')
                            ->label(__('feedback_to_writer'))
                            ->required()
                            ->minLength(10)
                            ->placeholder(__('revision_placeholder'))
                            ->rows(6)
                            ->helperText(__('revision_helper')),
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
                            ->title(__('revision_request_sent'))
                            ->success()
                            ->send();
                    }),

                Action::make('approveByEditor')
                    ->label(__('approve_send_redaktur'))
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
                            ->title(__('article_approved_supervisor'))
                            ->success()
                            ->send();
                    }),

                Action::make('sendToRedaktur')
                    ->label(__('send_to_final_review'))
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
                            ->title(__('article_sent_redaktur'))
                            ->success()
                            ->send();
                    }),

                Action::make('returnToDraft')
                    ->label(__('return_to_draft'))
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->form([
                        \Filament\Forms\Components\Textarea::make('return_reason')
                            ->label(__('reason_return_draft'))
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
                            ->title(__('article_returned_draft'))
                            ->success()
                            ->send();
                    }),

                Action::make('publish')
                    ->label(__('publish'))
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
                            ->title(__('article_published'))
                            ->success()
                            ->send();
                    }),

                Action::make('archive')
                    ->label(__('archive'))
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
                            ->title(__('article_archived'))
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
                        ->label(__('publish_selected'))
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
                        ->label(__('mark_as_featured'))
                        ->icon('heroicon-o-star')
                        ->action(fn ($records) => $records->each->update(['is_featured' => true]))
                        ->color('warning'),
                    BulkAction::make('unfeature')
                        ->label(__('remove_from_featured'))
                        ->icon('heroicon-o-star')
                        ->action(fn ($records) => $records->each->update(['is_featured' => false]))
                        ->color('gray'),
                    BulkAction::make('mark_popular')
                        ->label(__('mark_as_popular'))
                        ->icon('heroicon-o-fire')
                        ->action(fn ($records) => $records->each->update(['is_popular' => true]))
                        ->color('danger'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
