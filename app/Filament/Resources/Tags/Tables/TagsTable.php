<?php

namespace App\Filament\Resources\Tags\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class TagsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('name')
                    ->label(__('name'))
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

                \Filament\Tables\Columns\IconColumn::make('is_active')
                    ->label(__('active'))
                    ->boolean()
                    ->sortable()
                    ->toggleable(),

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
                \Filament\Tables\Filters\TernaryFilter::make('is_active')
                    ->label(__('active'))
                    ->boolean()
                    ->trueLabel(__('active'))
                    ->falseLabel(__('inactive'))
                    ->native(false),

                \Filament\Tables\Filters\Filter::make('has_articles')
                    ->label(__('has_articles'))
                    ->query(fn ($query) => $query->has('articles'))
                    ->toggle(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    \Filament\Actions\BulkAction::make('activate')
                        ->label(__('activate_selected'))
                        ->icon('heroicon-o-check-circle')
                        ->action(fn ($records) => $records->each->update(['is_active' => true]))
                        ->color('success'),

                    \Filament\Actions\BulkAction::make('deactivate')
                        ->label(__('deactivate_selected'))
                        ->icon('heroicon-o-x-circle')
                        ->action(fn ($records) => $records->each->update(['is_active' => false]))
                        ->color('warning'),
                ]),
            ])
            ->defaultSort('name', 'asc');
    }
}
