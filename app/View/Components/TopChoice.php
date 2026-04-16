<?php

namespace App\View\Components;

use App\Interfaces\SeriesRepositoryInterface;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TopChoice extends Component
{
    public function __construct(
        protected SeriesRepositoryInterface $series
    ) {

    }

    public function render(): View
    {
        return view('components.top-choice', [
            'topChoiceSeries' => $this->series->getAll(['is_top_choice' => true])
        ]);
    }
}
