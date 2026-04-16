<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Search extends Component
{
    public function render(): View
    {
        return view('components.search');
    }
}
