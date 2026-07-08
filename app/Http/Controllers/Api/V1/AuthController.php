<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\LoginUserRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Models\User;
use App\Http\Resources\UserResource;

class AuthController extends Controller
{
    public function register(StoreUserRequest $request){
        $user = User::create($request->all());
        //TODO валидация ошибок на русском языке
        Auth::login($user);

        return new UserResource($user);
    }

     public function login(LoginUserRequest $request){
        if(!Auth::attempt($request->only(['login', 'password']))) {
            return response()->json([
                'message' => 'Не совпадает логин или пароль'
            ], 401);
        }

        $credentials = $request->validate([
            'login' => ['required'],
            'password' => ['required'],
        ]);

        $user = Auth::user();

        return response()->json([
            'user' => new UserResource($user),
            'token' => $user->createToken($user->login)->plainTextToken
        ]);
    }

    public function user()
    {
        return new UserResource(Auth::user());
    }

     public function logout(Request $request){
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

         return response()->json([
                'message' => 'Пользователь вышел из сервиса'
            ]);
    }
}
