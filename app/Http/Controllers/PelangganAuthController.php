<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PelangganAuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (Auth::check() && Auth::user()->isPelanggan()) {
            return redirect()->route('pelanggan.dashboard');
        }

        if (Auth::check() && Auth::user()->isOwner()) {
            return redirect()->route('owner.dashboard');
        }

        if (Auth::check() && Auth::user()->isKaryawanToko()) {
            return redirect()->route('karyawan.dashboard');
        }

        if ($request->filled('redirect')) {
            $request->session()->put('url.intended', $this->normalizeRedirectUrl($request->redirect));
        }

        return view('pelanggan.login');
    }

    public function showRegister()
    {
        if (Auth::check() && Auth::user()->isPelanggan()) {
            return redirect()->route('pelanggan.dashboard');
        }

        if (Auth::check() && Auth::user()->isOwner()) {
            return redirect()->route('owner.dashboard');
        }

        if (Auth::check() && Auth::user()->isKaryawanToko()) {
            return redirect()->route('karyawan.dashboard');
        }

        return view('pelanggan.register');
    }

    public function register(Request $request)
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

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_PELANGGAN,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('url.intended');

        return redirect()->route('pelanggan.dashboard')
            ->with('success', 'Pendaftaran berhasil. Selamat datang di '.config('app.name').'!');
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

        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        $request->session()->regenerate();

        if (! Auth::user()->isPelanggan()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('pelanggan.login')
                ->withErrors([
                    'email' => 'Email atau kata sandi tidak sesuai.',
                ]);
        }

        $request->session()->forget('url.intended');

        return redirect()->route('pelanggan.dashboard')
            ->with('success', 'Login berhasil. Selamat datang kembali!');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')
            ->with('success', 'Anda berhasil logout.');
    }

    protected function normalizeRedirectUrl(?string $redirectUrl): ?string
    {
        if (blank($redirectUrl)) {
            return null;
        }

        $parts = parse_url($redirectUrl);

        if ($parts === false) {
            return null;
        }

        $path = $parts['path'] ?? '/';

        $hasUnsafePrefix = Str::startsWith($path, '//')
            || str_starts_with($path, '/'.chr(92));

        if (! Str::startsWith($path, '/') || $hasUnsafePrefix) {
            return null;
        }

        $host = $parts['host'] ?? null;
        $scheme = strtolower($parts['scheme'] ?? '');

        if ($host !== null && (
            ! in_array($scheme, ['http', 'https'], true)
            || strtolower($host) !== strtolower(request()->getHost())
        )) {
            return null;
        }

        if ($host === null && isset($parts['scheme'])) {
            return null;
        }

        return $path
            .(isset($parts['query']) ? '?'.$parts['query'] : '')
            .(isset($parts['fragment']) ? '#'.$parts['fragment'] : '');
    }
}
