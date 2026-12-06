<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RekomendasiAccessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            $request->session()->put('url.intended', $request->fullUrl());

            return redirect()->route('pelanggan.login', ['redirect' => $request->fullUrl()]);
        }

        $user = Auth::user();

        if (! $user->isOwner() && ! $user->isPelanggan()) {
            Auth::logout();

            return redirect()->route('beranda');
        }

        return $next($request);
    }
}
