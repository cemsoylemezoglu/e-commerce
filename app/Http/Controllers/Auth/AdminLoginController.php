<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.admin-login');
    }

    public function login(Request $request)
    {
        // Basit admin girişi - şifresiz
        if ($request->email === 'admin' && $request->password === 'admin') {
            // Admin session oluştur
            session(['admin_logged_in' => true]);
            return redirect()->route('panel.dashboard');
        }

        return redirect()->back()->withErrors(['email' => 'Kullanıcı adı veya şifre hatalı.']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_logged_in');
        return redirect()->route('admin.login');
    }
}
