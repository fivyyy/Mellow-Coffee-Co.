<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Показать форму регистрации
    public function showRegister()
    {
        return view('auth.register', [
            'page' => 'register',
            'pageTitle' => 'Регистрация',
            'isDarkMode' => true,
            'menuItems' => [],
            'currentIndex' => 0,
            'nextPage' => 'shop',
            'prevPage' => 'shop',
        ]);
    }

    // Обработка регистрации
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.required' => 'Укажите имя',
            'email.required' => 'Укажите email',
            'email.email' => 'Некорректный email',
            'email.unique' => 'Email уже занят',
            'password.required' => 'Укажите пароль',
            'password.min' => 'Пароль должен быть минимум 6 символов',
            'password.confirmed' => 'Пароли не совпадают',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        Auth::login($user);

        return redirect()->route('shop')->with('success', 'Регистрация успешна!');
    }

    // Показать форму входа
    public function showLogin()
    {
        return view('auth.login', [
            'page' => 'login',
            'pageTitle' => 'Вход',
            'isDarkMode' => true,
            'menuItems' => [],
            'currentIndex' => 0,
            'nextPage' => 'shop',
            'prevPage' => 'shop',
        ]);
    }

    // Обработка входа
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Укажите email',
            'email.email' => 'Некорректный email',
            'password.required' => 'Укажите пароль',
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            // Если админ - перенаправляем в админку
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('shop')->with('success', 'Вы вошли!');
        }

        return back()->withErrors([
            'email' => 'Неверный email или пароль',
        ])->withInput();
    }

    // Выход
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('shop')->with('success', 'Вы вышли из аккаунта');
    }
}
