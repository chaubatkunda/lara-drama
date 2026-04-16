<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Interfaces\AuthRepositoryInterface;
use Illuminate\Http\Request;

class RegisterController extends Controller
{

    public function __construct(protected AuthRepositoryInterface $authRepository)
    {
    }

    public function index()
    {
        return view('pages.auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'profile' => 'required|image|mimes:jpeg,png,jpg,svg|max:2048',
        ]);
        $this->authRepository->register($request);


        return to_route('home')->with('success', 'Berhasil mendaftar');

    }
}
