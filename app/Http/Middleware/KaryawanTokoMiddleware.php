<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class KaryawanTokoMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            $request->session()->put('url.intended', $request->fullUrl());

            return redirect()->route('karyawan.login');
        }

        $user = Auth::user();

        if (! $user->isKaryawanToko()) {
            if ($user->isOwner()) {
                return redirect()->route('owner.dashboard');
            }

            if ($user->isPelanggan()) {
                return redirect()->route('pelanggan.dashboard');
            }

            Auth::logout();

            return redirect()->route('beranda');
        }

        return $next($request);
    }
}
