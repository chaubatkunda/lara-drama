<?php

namespace App\Http\Resources;

use App\Models\CoinTopUp;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin CoinTopUp */
class CoinTopUpResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'coin_amount' => $this->coin_amount,
            'amount' => $this->amount,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'user_id' => $this->user_id,
            'coin_package_id' => $this->coin_package_id,

            'coinPackage' => new CoinPackageResource($this->whenLoaded('coinPackage')),
        ];
    }
}
