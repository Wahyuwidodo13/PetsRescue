<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string|max:20|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = new User();
        $user->forceFill($data)->save(); // password otomatis di-hash

        AuditLog::record($user->id, 'register');
        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (! Auth::attempt($data + ['status' => 'aktif'])) {
            return back()->withErrors(['email' => 'Email/password salah atau akun tidak aktif.']);
        }

        $request->session()->regenerate();

        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}