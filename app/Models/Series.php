<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Series extends Model
{
    protected $fillable = [
        'genre_id',
        'title',
        'slug',
        'thumbnail',
        'description',
        'age_rating',
        'release_year',
        'is_trending',
        'is_top_choice',
    ];

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    public function episodes(): HasMany
    {
        return $this->hasMany(SeriesEpisode::class);
    }

    protected function casts(): array
    {
        return [
            'is_trending' => 'boolean',
            'is_top_choice' => 'boolean',
        ];
    }
}
