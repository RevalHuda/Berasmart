<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->isOwner()) {
            return redirect()->route('owner.dashboard');
        }

        if (Auth::check() && Auth::user()->isPelanggan()) {
            return redirect()->route('pelanggan.dashboard');
        }

        if (Auth::check() && Auth::user()->isKaryawanToko()) {
            return redirect()->route('karyawan.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        if (Auth::check() && Auth::user()->isOwner()) {
            return redirect()->route('owner.dashboard');
        }

        if (Auth::check() && Auth::user()->isPelanggan()) {
            return redirect()->route('pelanggan.dashboard');
        }

        if (Auth::check() && Auth::user()->isKaryawanToko()) {
            return redirect()->route('karyawan.dashboard');
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (! Auth::user()->isOwner()) {
                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                throw ValidationException::withMessages([
                    'email' => 'Email atau password yang dimasukkan salah.',
                ]);
            }

            $request->session()->forget('url.intended');

            return redirect()->route('owner.dashboard');
        }

        throw ValidationException::withMessages([
            'email' => 'Email atau password yang dimasukkan salah.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
