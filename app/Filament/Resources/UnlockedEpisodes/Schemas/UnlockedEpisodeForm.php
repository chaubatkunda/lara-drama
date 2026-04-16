<?php

namespace App\Filament\Resources\UnlockedEpisodes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class UnlockedEpisodeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('series_episode_id')
                    ->relationship('seriesEpisode', 'title')
                    ->required(),
            ]);
    }
}
