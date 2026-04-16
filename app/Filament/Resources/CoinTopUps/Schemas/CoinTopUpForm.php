<?php

namespace App\Filament\Resources\CoinTopUps\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CoinTopUpForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->default(fn() => 'TOPUP-'.Str::random(6))
                    ->readOnly()
                    ->required(),
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('coin_package_id')
                    ->relationship('coinPackage', 'title')
                    ->required(),
//                TextInput::make('coin_amount')
//                    ->required()
//                    ->numeric(),
//                TextInput::make('amount')
//                    ->required()
//                    ->numeric(),
                Select::make('status')
                    ->options(['pending' => 'Pending', 'completed' => 'Completed', 'failed' => 'Failed'])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
