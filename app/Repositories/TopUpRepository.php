<?php

namespace App\Repositories;

use App\Interfaces\TopUpRepositoryInterface;
use App\Models\CoinPackage;
use App\Models\CoinTopUp;
use Illuminate\Http\Request;

class TopUpRepository implements TopUpRepositoryInterface
{
    public function create(Request $request)
    {
        $coinPackage = CoinPackage::find($request->coin_package);
//        dd($coinPackage);
        $topUp = CoinTopUp::create([
            'code' => 'TOPUP-'.str()->random(10),
            'user_id' => auth()->user()->id,
            'coin_package_id' => $coinPackage->id,
            'coin_amount' => $coinPackage->coin_amount + $coinPackage->bonus_amount,
            'amount' => $coinPackage->price,
        ]);

        return $topUp;
    }
}
