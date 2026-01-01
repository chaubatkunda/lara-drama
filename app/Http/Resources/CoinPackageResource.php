<?php

namespace App\Http\Resources;

use App\Models\CoinPackage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin CoinPackage */
class CoinPackageResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'coin_amount' => $this->coin_amount,
            'bonus_amount' => $this->bonus_amount,
            'price' => $this->price,
            'is_active' => $this->is_active,
            'display_order' => $this->display_order,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
