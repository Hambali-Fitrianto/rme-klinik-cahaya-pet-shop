<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function main()
    {
        if (Auth::user()) {
            return redirect()->intended(RouteServiceProvider::HOME);
        }
        return view('auth.login');
    }

    public function authtenticate(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credential = $request->only('username', 'password');

        if (Auth::attempt($credential)) {
            return redirect()->intended(RouteServiceProvider::HOME);
        }

        return redirect()->route('login')->withErrors(['failed' => 'Periksa Username/Password Anda.']);
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        Auth::logout();
        return redirect()->route('login');
    }
}
