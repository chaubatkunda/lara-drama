<?php

namespace App\Http\Resources;

use App\Models\WatchProgress;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin WatchProgress */
class WatchProgressResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'is_completed' => $this->is_completed,
            'las_watched' => $this->las_watched,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'user_id' => $this->user_id,
            'series_episode_id' => $this->series_episode_id,

            'seriesEpisode' => new SeriesEpisodeResource($this->whenLoaded('seriesEpisode')),
        ];
    }
}
