<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('page.login.index');
    }

    public function registerForm()
    {
        return view('page.register.index');
    }

    public function register(Request $request)
    {
        if (User::where('email', $request->email)->exists()) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'This email is already registered.']);
        }
        $request->validate([
            'password' => [
                'required',
                'min:9',
                'regex:/[A-Za-z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/'
            ],
        ]);

        $email = $request->email;
        $username = strstr($email, '@', true);
        $name_code = strtolower(substr($username, 0, 1))
            . '_'
            . Str::lower(Str::random(10));
        $user = User::create([
            'name' => $username,
            'name_code' => $name_code,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        $user->assignRole('user');

        Auth::login($user);

        return redirect('/links');
    }

    public function login(Request $request)
    {
        if (Auth::attempt($request->only('email', 'password'))) {
            return redirect('/links');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
