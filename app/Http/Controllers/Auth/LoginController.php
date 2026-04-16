<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Interfaces\AuthRepositoryInterface;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function __construct(
        protected AuthRepositoryInterface $authRepository
    ) {
    }

    public function index()
    {
        return view('pages.auth.login');

    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $this->authRepository->login($request);
        $request->session()->regenerate();
        return redirect()->intended('home');

    }
}
