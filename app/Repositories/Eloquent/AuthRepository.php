<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\AuthRepositoryInterface;
use Illuminate\Support\Facades\Hash;
   use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthRepository implements AuthRepositoryInterface
{
    public function register(array $data)
    {
        $data['password'] = Hash::make($data['password']);

        return User::create($data);
    }



public function login(array $credentials): array
{
    if (! Auth::attempt($credentials)) {
        throw ValidationException::withMessages([
            'email' => ['Email atau password salah.'],
        ]);
    }

    $user = Auth::user();

    $token = $user->createToken('auth-token')->plainTextToken;

    return [
        'user' => $user,
        'token' => $token,
    ];
}

    public function logout($user)
    {
        $user->currentAccessToken()->delete();
    }

   public function profile($user)
{
    return $user;
}
}