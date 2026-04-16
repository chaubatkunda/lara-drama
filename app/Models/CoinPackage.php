<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CoinPackage extends Model
{
    protected $fillable = [
        'title',
        'coin_amount',
        'bonus_amount',
        'price',
        'is_active',
        'display_order',
    ];

    public static function boot()
    {
        parent::boot();
        static::addGlobalScope('order', function ($query) {
            $query->orderBy('display_order', 'asc');
        });
        static::creating(function ($model) {
            $model->display_order = static::max('display_order') + 1;
        });
//        static::updating(function ($model) {
//            $model->display_order = static::max('display_order') + 1;
//        });
        static::deleting(function ($model) {
            self::where('display_order', '>', $model->display_order)->decrement('display_order');
        });
    }

    public function coinTopUps(): HasMany
    {
        return $this->hasMany(CoinTopUp::class);
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'price' => 'decimal:2',
        ];
    }
}
