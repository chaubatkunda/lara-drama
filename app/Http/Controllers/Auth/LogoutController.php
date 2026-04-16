<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Interfaces\AuthRepositoryInterface;

class LogoutController extends Controller
{
    public function __construct(
        protected AuthRepositoryInterface $authRepository
    ) {
    }

    public function __invoke()
    {
        $this->authRepository->logout();
        return to_route('home');

    }
}
