<?php

namespace App\Http\Resources;

use App\Models\UnlockedEpisode;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin UnlockedEpisode */
class UnlockedEpisodeResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'user_id' => $this->user_id,
            'series_episode_id' => $this->series_episode_id,

            'seriesEpisode' => new SeriesEpisodeResource($this->whenLoaded('seriesEpisode')),
        ];
    }
}
