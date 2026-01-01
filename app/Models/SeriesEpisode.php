<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeriesEpisode extends Model
{
    protected $fillable = [
        'series_id',
        'episode_number',
        'title',
        'description',
        'video',
        'is_locked',
        'unlock_cost',
    ];

    public function series(): BelongsTo
    {
        return $this->belongsTo(Series::class);
    }

    public function unlockedEpisodes(): HasMany
    {
        return $this->hasMany(UnlockedEpisode::class);
    }

    public function watchProgress(): HasMany
    {
        return $this->hasMany(WatchProgress::class);
    }

    protected function casts(): array
    {
        return [
            'is_locked' => 'boolean',
            'unlock_cost' => 'integer',
        ];
    }
}
