<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($credentials['login'] === 'Admin26' && $credentials['password'] === 'Demo20') {
            session(['is_admin' => true]);
            return redirect()->route('admin.dashboard');
        }

        if (Auth::attempt(['login' => $credentials['login'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return redirect()->intended(route('cabinet'));
        }

        return back()->withErrors([
            'login' => 'Неверный логин или пароль. Проверьте данные и попробуйте снова.',
        ])->onlyInput('login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'login' => ['required', 'string', 'min:6', 'regex:/^[a-zA-Z0-9]+$/', 'unique:users,login'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'fio' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
        ], [
            'login.regex' => 'Логин должен содержать только латинские буквы и цифры.',
            'login.min' => 'Логин должен быть минимум 6 символов.',
            'password.min' => 'Пароль должен содержать минимум 8 символов.',
        ]);

        $user = User::create([
            'name' => $validated['fio'],
            'login' => $validated['login'],
            'password' => Hash::make($validated['password']),
            'fio' => $validated['fio'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
        ]);

        Auth::login($user);

        return redirect()->route('cabinet')->with('success', 'Регистрация успешна!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        session()->forget('is_admin');

        return redirect('/');
    }
}
