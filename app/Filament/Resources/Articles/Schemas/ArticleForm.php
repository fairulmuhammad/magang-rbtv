<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Schemas\Schema;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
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
                    ->formatStateUsing(function ($record) {
                        if (!$record) {
                            return null;
                        }

                        $path = $record->getRawOriginal('featured_image_url');

                        if (empty($path)) {
                            return null;
                        }

                        if (str_starts_with($path, 'http')) {
                            return $path;
                        }

                        return str_starts_with($path, 'storage/') ? substr($path, 8) : $path;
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
                    ->disabled(fn () => \Illuminate\Support\Facades\Auth::user()->isWriter()),

                \Filament\Forms\Components\Toggle::make('is_popular')
                    ->label('Popular Article')
                    ->helperText('Show in popular section')
                    ->disabled(fn () => \Illuminate\Support\Facades\Auth::user()->isWriter()),

                \Filament\Forms\Components\Toggle::make('is_trending')
                    ->label('Trending Article')
                    ->helperText('Show in trending section'),

                \Filament\Forms\Components\TextInput::make('display_priority')
                    ->label('Display Priority')
                    ->numeric()
                    ->default(0)
                    ->helperText('Higher number = higher priority (0-100)')
                    ->disabled(fn () => \Illuminate\Support\Facades\Auth::user()->isWriter()),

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
