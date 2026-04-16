<?php

namespace App\Filament\Resources\CoinPackages\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;

class CoinPackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('coin_amount')
                    ->required()
                    ->numeric(),
                TextInput::make('bonus_amount')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('price')
                    ->mask(RawJs::make('$money($input)'))
                    ->stripCharacters(',')
                    ->required()
                    ->numeric()
                    ->label('Price')
                    ->prefix('Rp'),
                Toggle::make('is_active')
                    ->default(true)
                    ->required(),
//                TextInput::make('display_order')
//                    ->required()
//                    ->numeric()
//                    ->default(0),
            ]);
    }
}
