<?php

namespace App\Interfaces;

use Illuminate\Http\Request;

interface TopUpRepositoryInterface
{
    public function create(Request $request);
}
