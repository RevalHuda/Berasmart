<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        if (! Auth::check()) {
            $request->session()->put('url.intended', $request->fullUrl());

            return redirect()->route('admin.login');
        }

        $user = Auth::user();

        if (! $user->isOwner()) {
            if ($user->isPelanggan()) {
                return redirect()->route('pelanggan.dashboard');
            }

            if ($user->isKaryawanToko()) {
                return redirect()->route('karyawan.dashboard');
            }

            Auth::logout();

            return redirect()->route('beranda');
        }

        return $next($request);
    }
}
