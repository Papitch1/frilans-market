<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class AuthController extends Controller
{
    /**
     * Показывает форму входа
     */
    public function showLogin()
    {
        return Inertia::render('Auth/Login', [
            'background' => [
                'image' => '/images/auth-bg.jpg',
                'overlay' => 'linear-gradient(rgba(255, 107, 53, 0.9), rgba(255, 142, 83, 0.9))'
            ]
        ]);
    }

    /**
     * Показывает форму регистрации
     */
    public function showRegister()
    {
        return Inertia::render('Auth/Register', [
            'background' => [
                'image' => '/images/auth-bg.jpg',
                'overlay' => 'linear-gradient(rgba(255, 107, 53, 0.9), rgba(255, 142, 83, 0.9))'
            ]
        ]);
    }

    /**
     * Обрабатывает регистрацию
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'telegram_username' => 'nullable', 'string', 'max:255', 'regex:/^[a-zA-Z0-9_]{5,}$/',
            'user_type' => 'required|in:client,freelancer',
            'skills' => 'nullable|string|max:500',
        ]);

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'telegram_username' => $validated['telegram_username'],
            'user_type' => $validated['user_type'],
            'is_client' => $validated['user_type'] === 'client',
        ];

        // Обработка навыков для фрилансеров
        if ($validated['user_type'] === 'freelancer' && !empty($validated['skills'])) {
            $skillsArray = array_map('trim', explode(',', $validated['skills']));
            $userData['skills'] = array_filter($skillsArray); // Удаляем пустые элементы
        }

        $user = User::create($userData);

        Auth::login($user);

        return redirect()->route('dashboard')->with('message', 'Добро пожаловать!');
    }

    /**
     * Обрабатывает вход
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard')->with('message', 'С возвращением!');
        }

        return back()->withErrors([
            'email' => 'Неверные учетные данные.',
        ])->onlyInput('email');
    }

    /**
     * Выход пользователя
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('message', ' До скорой встречи!');
    }
}
