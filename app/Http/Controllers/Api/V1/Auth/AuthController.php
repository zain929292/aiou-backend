<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User\User;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiResponseTrait;
    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request['email'])->first(); 

        if(!$user || !Hash::check($request['password'], $user->password))
            {
                return $this->errorResponse(
                    'The provided credentials are incorrect.',
                     null,
                     401
                );
            }
        $token = $user->createToken('any-token')->plainTextToken;
        return response()->json([
            'message' => 'Login Successfully',
            'user' => UserResource::make($user),
            'token' => $token
        ], 200);
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message'=> 'Logout Successfully',
        ]);
    }

}
