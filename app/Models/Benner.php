<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Benner extends Model
{
    protected $fillable = [
        'title',
        'image',
        'link',
    ];
}
