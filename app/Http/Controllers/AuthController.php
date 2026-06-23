<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            $user = \App\Models\User::find(Auth::id()); 
            $user->update(['session_id' => session()->getId()]);

            return redirect()->intended('/dashboard');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password salah.']);
    }

            public function logout(Request $request)
            {
                // Mengambil user dari ID yang sedang login
                $userId = Auth::id(); 
                
                if ($userId) {
                    // Mengambil model User secara eksplisit agar method update() pasti tersedia
                    $user = \App\Models\User::find($userId);
                    
                    if ($user) {
                        $user->update(['session_id' => null]);
                    }
                }

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect('/login');
            }
}