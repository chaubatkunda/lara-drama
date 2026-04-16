<?php

namespace App\Filament\Resources\Series\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class SeriesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('series')
                    ->description('Lorem Ipsum Series Description')
                    ->icon(Heroicon::ComputerDesktop)
                    ->schema([
                        Grid::make()
                            ->schema([
                                Select::make('genre_id')
                                    ->relationship('genre', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->label('Genre'),
                                TextInput::make('title')
                                    ->label('Title')
                                    ->autocomplete('OFF')
                                    ->required(),
                                TextInput::make('slug')
                                    ->unique(ignoreRecord: true)
                                    ->label('Slug')
                                    ->autocomplete('OFF')
                                    ->required(),
                                RichEditor::make('description')
                                    ->label('Description'),
                                FileUpload::make('thumbnail')
                                    ->label('Thumbnail')
                                    ->required(),

                                TextInput::make('age_rating')
                                    ->label('Age Rating')
                                    ->required(),
                                TextInput::make('release_year')
                                    ->label('Release Year')
                                    ->required(),
                                Toggle::make('is_trending')
                                    ->label('Trending')
                                    ->required(),
                                Repeater::make('episodes')
                                    ->relationship('episodes')
                                    ->schema([
                                        TextInput::make('episode_number')
                                            ->required()
                                            ->label('Episode Number'),
                                        TextInput::make('title')
                                            ->required()
                                            ->label('Title'),
                                        RichEditor::make('description')
                                            ->required()
                                            ->label('Description'),
                                        FileUpload::make('video')
                                            ->required()
                                            ->label('Videos'),
                                        Toggle::make('is_locked')
                                            ->required()
                                            ->default(false)
                                            ->label('Locked'),
                                        TextInput::make('unlock_cost')
                                            ->label('Unlock Cost'),
                                    ])
                                    ->label('Episode')
                                    ->columnSpanFull()
                                    ->collapsed(false),
                            ])
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
