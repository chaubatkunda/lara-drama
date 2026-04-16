<?php

namespace App\Filament\Resources\Series\Tables;

use App\Models\Genre;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SeriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('genre.name')
                    ->label('Genre')
                    ->searchable(),
                TextColumn::make('title')
                    ->label('Title')
                    ->searchable(),
//                TextColumn::make('slug')
//                    ->searchable(),
//                TextColumn::make('thumbnail')
//                    ->searchable(),
                TextColumn::make('age_rating')
                    ->searchable(),
                TextColumn::make('release_year')
                    ->searchable(),
                ToggleColumn::make('is_trending'),
                ToggleColumn::make('is_top_choice')
                    ->onColor('success')
                    ->offColor('danger'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('genre_id')
                    ->label('Genre')
                    ->options(Genre::all()->pluck('name', 'id'))
                    ->searchable(),
            ])
            ->recordActions([
                EditAction::make()
                    ->label(''),
                ViewAction::make()
                    ->label(''),
                DeleteAction::make()
                    ->successNotificationTitle('Success Delete')
                    ->label(''),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
