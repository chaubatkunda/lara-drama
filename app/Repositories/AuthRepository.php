<?php

namespace App\Repositories;

use App\Interfaces\AuthRepositoryInterface;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;

class AuthRepository implements AuthRepositoryInterface
{
    public function register(Request $request): bool
    {
        $path = $request->file('profile')->store('profiles', 'public');

        $user = User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'user',
            'profile_picture' => $path,
        ]);

        Auth::login($user);

        return true;
    }


    public function login(Request $request): bool
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return false;
        }
        return true;
    }

    public function logout(): void
    {
        Auth::logout();
//        return true;
    }
}
