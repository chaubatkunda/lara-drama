<?php

namespace App\View\Components;

use App\Interfaces\BennerRepositoryInterface;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Benner extends Component
{
    public function __construct(
        protected BennerRepositoryInterface $benners
    ) {

    }

    public function render(): View
    {
        return view('components.benner', [
            'benners' => $this->benners->getAll(),
        ]);
    }
}
