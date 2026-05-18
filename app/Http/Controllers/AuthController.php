<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return auth()->user()->role === 'admin' ? redirect('/admin/dashboard') : redirect('/');
        }
        return back()->withErrors(['email' => 'Email atau password salah.']);
    }
    public function showRegister() { return view('auth.register'); }
    public function register(Request $request) {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return redirect('/login')->with('success', 'Registrasi berhasil, silahkan login.');
    }
    public function logout() { Auth::logout(); return redirect('/'); }
}
