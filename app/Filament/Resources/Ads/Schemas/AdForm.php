<?php

namespace App\Filament\Resources\Ads\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class AdForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Advertisement Details')
                    ->description('Configure your advertisement content and appearance')
                    ->schema([
                        TextInput::make('title')
                            ->label('Ad Title')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g., Special Summer Sale')
                            ->helperText('A compelling title for your advertisement'),

                        Select::make('position')
                            ->label('Ad Position')
                            ->options(\App\Models\Ad::getPositions())
                            ->required()
                            ->live()
                            ->helperText('Choose where this ad should appear on the site'),

                        Placeholder::make('position_guide')
                            ->label('')
                            ->content(fn (Get $get): string => match ($get('position')) {
                                'sidebar' => '📍 **Sidebar**: Appears on the right side of articles and homepage. Recommended size: 300x250px (square/portrait). Best for: Brand awareness, ongoing campaigns.',
                                'header' => '📍 **Header**: Displays at the top of pages, high visibility. Recommended size: 1200x90px (wide banner). Best for: Important announcements, site-wide promotions.',
                                'footer' => '📍 **Footer**: Shows at page bottom with dark theme. Recommended size: 1200x120px (wide banner). Best for: Secondary offers, newsletter signups.',
                                'inline_content' => '📍 **Inline Content**: Embedded within article content. Recommended size: 1200x675px (16:9 landscape). Best for: Native advertising, sponsored content.',
                                default => 'Select a position to see recommendations.',
                            }),
                    ])->columns(1),

                Section::make('Media')
                    ->description('Upload your advertisement image')
                    ->schema([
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
                            ->helperText(fn (Get $get): string => match ($get('position')) {
                                'sidebar' => '📏 Recommended: 300x250px | Format: JPG, PNG, WebP | Max: 5MB',
                                'header' => '📏 Recommended: 1200x90px (wide banner) | Format: JPG, PNG, WebP | Max: 5MB',
                                'footer' => '📏 Recommended: 1200x120px (wide banner) | Format: JPG, PNG, WebP | Max: 5MB',
                                'inline_content' => '📏 Recommended: 1200x675px (16:9 ratio) | Format: JPG, PNG, WebP | Max: 5MB',
                                default => '📏 Recommended: 1200x675px (16:9 ratio) | Format: JPG, PNG, WebP | Max: 5MB',
                            }),
                    ])->columns(1),

                Section::make('Link & Status')
                    ->description('Configure ad behavior and visibility')
                    ->schema([
                        TextInput::make('link_url')
                            ->label('Destination URL')
                            ->url()
                            ->required()
                            ->placeholder('https://example.com')
                            ->helperText('Where users will be redirected when they click the ad (must start with http:// or https://)'),

                        Select::make('status')
                            ->label('Status')
                            ->options(\App\Models\Ad::getStatuses())
                            ->default('active')
                            ->required()
                            ->helperText('Only active ads will be displayed on the site. Set to inactive to temporarily hide.'),
                    ])->columns(2),

                Section::make('Analytics Preview')
                    ->description('View performance metrics after ad goes live')
                    ->schema([
                        Placeholder::make('views')
                            ->label('Total Views')
                            ->content(fn ($record) => $record?->views ? number_format($record->views) : 'N/A'),

                        Placeholder::make('clicks')
                            ->label('Total Clicks')
                            ->content(fn ($record) => $record?->clicks ? number_format($record->clicks) : 'N/A'),

                        Placeholder::make('ctr')
                            ->label('Click-Through Rate (CTR)')
                            ->content(fn ($record) => $record?->getClickThroughRate() ?? 'N/A'),

                        Placeholder::make('last_clicked')
                            ->label('Last Clicked')
                            ->content(fn ($record) => $record?->last_clicked_at
                                ? $record->last_clicked_at->diffForHumans()
                                : 'Never'),
                    ])
                    ->columns(4)
                    ->hidden(fn ($record) => !$record),
            ]);
    }
}
