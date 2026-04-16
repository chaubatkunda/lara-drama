<?php

namespace App\Repositories;

use App\Interfaces\SeriesRepositoryInterface;
use App\Models\Series;
use Illuminate\Pagination\LengthAwarePaginator;
use LaravelIdea\Helper\App\Models\_IH_Series_C;

class SeriesRepository implements SeriesRepositoryInterface
{
    public function getAll(
        $filters = [],
        $limit = 10
    ): _IH_Series_C|LengthAwarePaginator|array {
        $querySeries = Series::query()
            ->with('genre')
            ->withCount('episodes');
        if (isset($filters['genre_id'])) {
            $querySeries->where('genre_id', $filters['genre_id']);
        }
        if (isset($filters['is_trending'])) {
            $querySeries->where('is_trending', $filters['is_trending']);
        }
        if (isset($filters['is_top_choice'])) {
            $querySeries->where('is_top_choice', $filters['is_top_choice']);
        }

        return $querySeries->paginate($limit);

    }

    public function getBySlug($slug): ?Series
    {
        return Series::query()
            ->with('genre')
            ->withCount('episodes')
            ->where('slug', $slug)->first();
    }

}
