<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate(['username' => ['required', 'string', 'max:50'], 'password' => ['required', 'string', 'max:255']]);
        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['username' => 'Tên đăng nhập hoặc mật khẩu chưa đúng.'])->onlyInput('username');
        }
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Bạn đã đăng xuất.');
    }
}
