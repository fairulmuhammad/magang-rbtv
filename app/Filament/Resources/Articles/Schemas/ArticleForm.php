<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Enums\WorkflowStatus;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('workflow_status_label')
                    ->label(__('workflow_status'))
                    ->disabled()
                    ->formatStateUsing(function (?Model $record) {
                        if (!$record) {
                            return __('draft');
                        }

                        try {
                            $enum = \App\Enums\WorkflowStatus::from($record->workflow_status ?? 'draft');
                            return $enum->label();
                        } catch (\ValueError) {
                            return ucfirst($record->workflow_status ?? 'draft');
                        }
                    })
                    ->columnSpanFull()
                    ->helperText(fn (?Model $record) => $record?->submitted_at ? __('submitted_on') . ' ' . $record->submitted_at->format('M d, Y H:i') : __('not_yet_submitted'))
                    ->hidden(fn (?Model $record) => $record === null),

                \Filament\Forms\Components\Textarea::make('revision_notes')
                    ->label(__('revision_notes'))
                    ->disabled(fn (?Model $record) => !(
                        $record
                        && auth()->user()?->can('requestRevisions', $record)
                        && in_array($record->workflow_status, [WorkflowStatus::UnderReview->value, WorkflowStatus::Revised->value], true)
                    ))
                    ->columnSpanFull()
                    ->rows(5)
                    ->placeholder(__('revision_feedback_writer'))
                    ->helperText(fn (?Model $record) => $record?->revision_notes_updated_at
                        ? __('received_on') . ' ' . $record->revision_notes_updated_at->format('M d, Y H:i')
                        : (
                            auth()->user()?->can('requestRevisions', $record ?? new \App\Models\Article())
                            ? __('use_request_revisions')
                            : (auth()->user()?->can('startReview', $record ?? new \App\Models\Article())
                                ? __('start_review_first')
                                : null)
                        ))
                    ->hidden(fn (?Model $record) => !$record || (
                        !$record->revision_notes
                        && !auth()->user()?->can('requestRevisions', $record)
                        && !auth()->user()?->can('startReview', $record)
                    )),

                \Filament\Forms\Components\TextInput::make('title')
                    ->label(__('title'))
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (string $context, $state, callable $set) {
                        if ($context === 'create') {
                            $set('slug', \Illuminate\Support\Str::slug($state));
                        }
                    }),

                \Filament\Forms\Components\TextInput::make('slug')
                    ->label(__('slug'))
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->columnSpanFull(),

                \Filament\Forms\Components\Textarea::make('excerpt')
                    ->label(__('excerpt'))
                    ->maxLength(500)
                    ->columnSpanFull()
                    ->helperText(__('excerpt_helper')),

                \Filament\Forms\Components\RichEditor::make('content')
                    ->label(__('content'))
                    ->required()
                    ->columnSpanFull()
                    ->toolbarButtons([
                        'attachFiles',
                        'blockquote',
                        'bold',
                        'bulletList',
                        'codeBlock',
                        'h2',
                        'h3',
                        'italic',
                        'link',
                        'orderedList',
                        'redo',
                        'strike',
                        'underline',
                        'undo',
                    ]),

                \Filament\Forms\Components\FileUpload::make('featured_image_url')
                    ->label(__('featured_image'))
                    ->image()
                    ->directory('articles')
                    ->disk('public')
                    ->visibility('public')
                    ->afterStateHydrated(function (FileUpload $component, mixed $state, ?Model $record): void {
                        $component->state($record?->getRawOriginal('featured_image_url'));
                    })
                    ->storeFileNamesIn('featured_image_original_name')
                    ->columnSpanFull(),

                \Filament\Forms\Components\Select::make('category_id')
                    ->label(__('category'))
                    ->relationship('category', 'name')
                    ->required()
                    ->createOptionForm([
                        \Filament\Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                    ]),

                \Filament\Forms\Components\Select::make('user_id')
                    ->label(__('author'))
                    ->relationship('user', 'name')
                    ->required()
                    ->default(fn () => \Illuminate\Support\Facades\Auth::id())
                    ->hidden(fn () => !\Illuminate\Support\Facades\Auth::user()->isAdmin())
                    ->disabled(fn () => !\Illuminate\Support\Facades\Auth::user()->isAdmin())
                    ->dehydrated(),

                \Filament\Forms\Components\Select::make('status')
                    ->label(__('status'))
                    ->options([
                        'draft' => __('draft'),
                        'published' => __('published'),
                        'archived' => __('archived'),
                    ])
                    ->required()
                    ->default('draft')
                    ->disabled(fn () => \Illuminate\Support\Facades\Auth::user()->isWriter()),

                \Filament\Forms\Components\DateTimePicker::make('published_at')
                    ->label(__('publish_date'))
                    ->default(now()),

                \Filament\Forms\Components\Toggle::make('is_featured')
                    ->label(__('featured_article'))
                    ->helperText(__('featured_helper'))
                    ->disabled(fn () => \Illuminate\Support\Facades\Auth::user()->isWriter())
                    ->hidden(fn (?Model $record) => $record === null),

                \Filament\Forms\Components\Toggle::make('is_popular')
                    ->label(__('popular_article'))
                    ->helperText(__('popular_helper'))
                    ->disabled(fn () => \Illuminate\Support\Facades\Auth::user()->isWriter())
                    ->hidden(fn (?Model $record) => $record === null),

                \Filament\Forms\Components\Toggle::make('is_trending')
                    ->label(__('trending_article'))
                    ->helperText(__('trending_helper'))
                    ->hidden(fn (?Model $record) => $record === null),

                \Filament\Forms\Components\TextInput::make('display_priority')
                    ->label(__('display_priority'))
                    ->numeric()
                    ->default(0)
                    ->helperText(__('priority_helper'))
                    ->disabled(fn () => \Illuminate\Support\Facades\Auth::user()->isWriter())
                    ->hidden(fn (?Model $record) => $record === null),


                \Filament\Forms\Components\Select::make('tags')
                    ->label(__('tags'))
                    ->relationship('tags', 'name')
                    ->multiple()
                    ->preload()
                    ->createOptionForm([
                        \Filament\Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
