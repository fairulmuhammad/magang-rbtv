<?php

namespace App\Filament\Resources\Categories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('name')
                    ->label(__('category_name'))
                    ->searchable()
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('slug')
                    ->label(__('slug'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                \Filament\Tables\Columns\ColorColumn::make('color')
                    ->label(__('color'))
                    ->toggleable(),

                \Filament\Tables\Columns\TextColumn::make('articles_count')
                    ->label(__('articles_count'))
                    ->counts('articles')
                    ->sortable()
                    ->badge(),

                \Filament\Tables\Columns\TextColumn::make('created_at')
                    ->label(__('created'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                \Filament\Tables\Columns\TextColumn::make('updated_at')
                    ->label(__('updated'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                \Filament\Tables\Filters\Filter::make('has_articles')
                    ->label(__('has_articles'))
                    ->query(fn ($query) => $query->has('articles')),
            ])
            ->recordActions([
                EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('name', 'asc');
    }
}
