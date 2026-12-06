<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PelangganMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            $request->session()->put('url.intended', $request->fullUrl());

            return redirect()->route('pelanggan.login', ['redirect' => $request->fullUrl()]);
        }

        $user = Auth::user();

        if (! $user->isPelanggan()) {
            if ($user->isOwner()) {
                return redirect()->route('owner.dashboard');
            }

            if ($user->isKaryawanToko()) {
                return redirect()->route('karyawan.dashboard');
            }

            Auth::logout();

            return redirect()->route('pelanggan.login');
        }

        return $next($request);
    }
}
