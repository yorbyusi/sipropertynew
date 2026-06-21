<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function loginForm()
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return redirect('/admin/dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // 🔥 FIX: ambil user admin langsung dari DB
    $user = \App\Models\User::where('email', $request->email)
            ->where('role', 'admin')
            ->first();

    // 🔥 cek password manual (lebih stabil di hosting)
    if (!$user || !\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
        return back()->withErrors([
            'email' => 'Invalid credentials',
        ]);
    }

    // login manual (bypass auth()->attempt issue di hosting)
    auth()->login($user);

    $request->session()->regenerate();

    return redirect('/admin/dashboard');
}

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }
}
