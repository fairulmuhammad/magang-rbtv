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
                    ->label('Workflow Status')
                    ->disabled()
                    ->formatStateUsing(function (?Model $record) {
                        if (!$record) {
                            return 'Draft';
                        }

                        try {
                            $enum = \App\Enums\WorkflowStatus::from($record->workflow_status ?? 'draft');
                            return $enum->label();
                        } catch (\ValueError) {
                            return ucfirst($record->workflow_status ?? 'draft');
                        }
                    })
                    ->columnSpanFull()
                    ->helperText(fn (?Model $record) => $record?->submitted_at ? 'Submitted on ' . $record->submitted_at->format('M d, Y H:i') : 'Not yet submitted')
                    ->hidden(fn (?Model $record) => $record === null),

                \Filament\Forms\Components\Textarea::make('revision_notes')
                    ->label('Revision Notes')
                    ->disabled(fn (?Model $record) => !(
                        $record
                        && auth()->user()?->can('requestRevisions', $record)
                        && in_array($record->workflow_status, [WorkflowStatus::UnderReview->value, WorkflowStatus::Revised->value], true)
                    ))
                    ->columnSpanFull()
                    ->rows(5)
                    ->placeholder('Write revision feedback for the writer...')
                    ->helperText(fn (?Model $record) => $record?->revision_notes_updated_at
                        ? 'Received on ' . $record->revision_notes_updated_at->format('M d, Y H:i')
                        : (
                            auth()->user()?->can('requestRevisions', $record ?? new \App\Models\Article())
                            ? 'Use Request Revisions to send feedback to the writer.'
                            : (auth()->user()?->can('startReview', $record ?? new \App\Models\Article())
                                ? 'Start review first, then you can request revisions with notes.'
                                : null)
                        ))
                    ->hidden(fn (?Model $record) => !$record || (
                        !$record->revision_notes
                        && !auth()->user()?->can('requestRevisions', $record)
                        && !auth()->user()?->can('startReview', $record)
                    )),

                \Filament\Forms\Components\TextInput::make('title')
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
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->columnSpanFull(),

                \Filament\Forms\Components\Textarea::make('excerpt')
                    ->label('Excerpt')
                    ->maxLength(500)
                    ->columnSpanFull()
                    ->helperText('A brief description of the article (optional)'),

                \Filament\Forms\Components\RichEditor::make('content')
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
                    ->label('Featured Image')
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
                    ->relationship('category', 'name')
                    ->required()
                    ->createOptionForm([
                        \Filament\Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                    ]),

                \Filament\Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required()
                    ->default(fn () => \Illuminate\Support\Facades\Auth::id())
                    ->hidden(fn () => !\Illuminate\Support\Facades\Auth::user()->isAdmin())
                    ->disabled(fn () => !\Illuminate\Support\Facades\Auth::user()->isAdmin())
                    ->dehydrated(),

                \Filament\Forms\Components\Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ])
                    ->required()
                    ->default('draft')
                    ->disabled(fn () => \Illuminate\Support\Facades\Auth::user()->isWriter()),

                \Filament\Forms\Components\DateTimePicker::make('published_at')
                    ->label('Publish Date')
                    ->default(now()),

                \Filament\Forms\Components\Toggle::make('is_featured')
                    ->label('Featured Article')
                    ->helperText('Show in main featured section')
                    ->disabled(fn () => \Illuminate\Support\Facades\Auth::user()->isWriter())
                    ->hidden(fn (?Model $record) => $record === null),

                \Filament\Forms\Components\Toggle::make('is_popular')
                    ->label('Popular Article')
                    ->helperText('Show in popular section')
                    ->disabled(fn () => \Illuminate\Support\Facades\Auth::user()->isWriter())
                    ->hidden(fn (?Model $record) => $record === null),

                \Filament\Forms\Components\Toggle::make('is_trending')
                    ->label('Trending Article')
                    ->helperText('Show in trending section')
                    ->hidden(fn (?Model $record) => $record === null),

                \Filament\Forms\Components\TextInput::make('display_priority')
                    ->label('Display Priority')
                    ->numeric()
                    ->default(0)
                    ->helperText('Higher number = higher priority (0-100)')
                    ->disabled(fn () => \Illuminate\Support\Facades\Auth::user()->isWriter())
                    ->hidden(fn (?Model $record) => $record === null),


                \Filament\Forms\Components\Select::make('tags')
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
