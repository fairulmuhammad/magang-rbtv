<?php

namespace App\Filament\Resources\Ads\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AdForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                FileUpload::make('image_url')
                    ->image()
                    ->required(),
                TextInput::make('link_url')
                    ->required(),
                Select::make('position')
                    ->options([
            'header' => 'Header',
            'sidebar' => 'Sidebar',
            'footer' => 'Footer',
            'inline_content' => 'Inline content',
        ])
                    ->required(),
                Select::make('status')
                    ->options(['active' => 'Active', 'inactive' => 'Inactive'])
                    ->default('active')
                    ->required(),
            ]);
    }
}
