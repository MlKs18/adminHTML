<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResourse;
use App\Models\User;
use App\Services\UserServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:2',
            'email' => 'required|string|email|unique:users',
            'password' => ['required','min:1'],
            'remember' => 'boolean',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),

        ]);
        Auth::login($user);

        $request->session()->regenerate();
        return response()->json([
            'status' => true,

            'user'=>new UserResourse($user),
            'message' => 'Успешное регистрация пользователя'
        ]);

    }
    public function logout(Request $request)
        {
            // 1. Выходим из системы (очищаем состояние аутентификации)
            Auth::guard('web')->logout();

            // 2. Инвалидируем текущую сессию (удаляем все данные сессии)
            $request->session()->invalidate();

            // 3. Генерируем новый CSRF-токен (для безопасности)
            $request->session()->regenerateToken();

            return response()->json([
                'status' => true,
                'message' => 'Вы успешно вышли из системы'
            ]);
        }

    public function login(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'remember' => 'boolean',
            'email' => 'required|string|email',
            'password' => ['required']
        ]);
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }
        $user = User::where('email',$request->email)->first();
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember'); // Получаем флаг

        if (!Auth::attempt($credentials, $remember)) {
            return response()->json(['message' => 'Invalid Credentials'], 401);
        }

        $request->session()->regenerate();

        return response()->json([
            'status' => true,
            'user' => new UserResourse(Auth::user()),
            'message' => 'Login successful'
        ]);

    }



}
