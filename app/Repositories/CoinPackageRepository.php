<?php

namespace App\Repositories;

use App\Interfaces\CoinPackageRepositoryInterface;
use App\Models\CoinPackage;
use Illuminate\Database\Eloquent\Collection;
use LaravelIdea\Helper\App\Models\_IH_CoinPackage_C;

class CoinPackageRepository implements CoinPackageRepositoryInterface
{
    public function getAll(): Collection|_IH_CoinPackage_C|array
    {
        return CoinPackage::query()
            ->orderBy('display_order')
            ->get();
    }
}
