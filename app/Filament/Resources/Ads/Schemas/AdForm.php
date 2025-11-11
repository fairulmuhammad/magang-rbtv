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
                    ->label('Ad Title')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Enter advertisement title'),
                    
                FileUpload::make('image_url')
                    ->label('Ad Image')
                    ->image()
                    ->directory('ads')
                    ->disk('public')
                    ->visibility('public')
                    ->acceptedFileTypes(['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'])
                    ->maxSize(5120) // 5MB max
                    ->imagePreviewHeight('200')
                    ->loadingIndicatorPosition('center')
                    ->panelAspectRatio('16:9')
                    ->panelLayout('integrated')
                    ->removeUploadedFileButtonPosition('top-right')
                    ->uploadButtonPosition('center')
                    ->required()
                    ->helperText('Upload an image for your advertisement. Max size: 5MB. Supported: JPG, PNG, GIF, WebP'),
                    
                TextInput::make('link_url')
                    ->label('Link URL')
                    ->url()
                    ->required()
                    ->placeholder('https://example.com')
                    ->helperText('Where users will be redirected when they click the ad'),
                Select::make('position')
                    ->label('Ad Position')
                    ->options(\App\Models\Ad::getPositions())
                    ->required()
                    ->helperText('Choose where this ad will be displayed on the website'),
                    
                Select::make('status')
                    ->label('Status')
                    ->options(\App\Models\Ad::getStatuses())
                    ->default('active')
                    ->required()
                    ->helperText('Control whether this ad is currently displayed to visitors'),
            ]);
    }
}
