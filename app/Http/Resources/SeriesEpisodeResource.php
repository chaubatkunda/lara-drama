<?php

namespace App\Http\Resources;

use App\Models\SeriesEpisode;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin SeriesEpisode */
class SeriesEpisodeResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'episode_number' => $this->episode_number,
            'title' => $this->title,
            'description' => $this->description,
            'video' => $this->video,
            'is_locked' => $this->is_locked,
            'unlock_cost' => $this->unlock_cost,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'series_id' => $this->series_id,

            'series' => new SeriesResource($this->whenLoaded('series')),
        ];
    }
}
