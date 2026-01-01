<?php

namespace App\Http\Resources;

use App\Models\Series;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Series */
class SeriesResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'thumbnail' => $this->thumbnail,
            'age_ating' => $this->age_ating,
            'release_year' => $this->release_year,
            'is_trending' => $this->is_trending,
            'is_top_choise' => $this->is_top_choise,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'genre_id' => $this->genre_id,

            'genre' => new GenreResource($this->whenLoaded('genre')),
        ];
    }
}
