<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{

    public function login(array $data)
    {
        $user = User::where('email', $data['email'])->first();

        if(!$user || !Hash::check($data['password'], $user->password))
            {
                throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
                ]);
            }
        $token = $user->createToken('hms-token')->plainTextToken;

        return [
            'user'=> $user,
            'token' => $token
        ];
    }
    public function logout(User $user)
    {
        $user->currentAccessToken()->delete();
    }
}