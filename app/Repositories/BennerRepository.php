<?php

namespace App\Repositories;

use App\Interfaces\BennerRepositoryInterface;
use App\Models\Benner;
use Illuminate\Database\Eloquent\Collection;
use LaravelIdea\Helper\App\Models\_IH_Benner_C;

class BennerRepository implements BennerRepositoryInterface
{
    public function getAll(): Collection|array|_IH_Benner_C
    {
        return Benner::query()->latest()->get();
    }
}
