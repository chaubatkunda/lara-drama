<?php

namespace App\Filament\Resources\Benners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BennerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Title')
                    ->autocomplete('off')
                    ->placeholder('Title')
                    ->required(),
                FileUpload::make('image')
                    ->label('Benner')
                    ->image()
                    ->directory('benners')
                    ->required(),
                TextInput::make('link')
                    ->autocomplete('off')
                    ->label('Link')
                    ->url()
                    ->placeholder('https://examples.com')
                    ->required(),
            ]);
    }
}
