<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WatchProgress extends Model
{
    protected $fillable = [
        'user_id',
        'series_episode_id',
        'is_completed',
        'last_watched',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function seriesEpisode(): BelongsTo
    {
        return $this->belongsTo(SeriesEpisode::class);
    }

    protected function casts(): array
    {
        return [
            'is_completed' => 'boolean',
        ];
    }
}
