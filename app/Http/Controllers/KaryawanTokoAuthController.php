<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class KaryawanTokoAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->isKaryawanToko()) {
            return redirect()->route('karyawan.dashboard');
        }

        if (Auth::check() && Auth::user()->isOwner()) {
            return redirect()->route('owner.dashboard');
        }

        if (Auth::check() && Auth::user()->isPelanggan()) {
            return redirect()->route('pelanggan.dashboard');
        }

        return view('karyawan.login');
    }

    public function login(Request $request)
    {
        if (Auth::check() && Auth::user()->isKaryawanToko()) {
            return redirect()->route('karyawan.dashboard');
        }

        if (Auth::check() && Auth::user()->isOwner()) {
            return redirect()->route('owner.dashboard');
        }

        if (Auth::check() && Auth::user()->isPelanggan()) {
            return redirect()->route('pelanggan.dashboard');
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password yang dimasukkan salah.',
            ]);
        }

        $request->session()->regenerate();

        if (! Auth::user()->isKaryawanToko()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Email atau password yang dimasukkan salah.',
            ]);
        }

        $request->session()->forget('url.intended');

        return redirect()->route('karyawan.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('karyawan.login');
    }
}
