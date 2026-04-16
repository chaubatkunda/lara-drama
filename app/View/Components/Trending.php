<?php

namespace App\View\Components;

use App\Interfaces\SeriesRepositoryInterface;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Trending extends Component
{
    public function __construct(
        protected SeriesRepositoryInterface $series
    ) {

    }

    public function render(): View
    {
        return view('components.trending', [
            'trendingSeries' => $this->series->getAll(['is_trending' => true]),
        ]);
    }
}
