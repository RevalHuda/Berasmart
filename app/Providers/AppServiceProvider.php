<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View as ViewFacade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ViewFacade::composer(['admin.dashboard', 'layouts.owner', 'layouts.karyawan'], function (View $view): void {
            $user = Auth::user();

            if (! $user instanceof User || (! $user->isOwner() && ! $user->isKaryawanToko())) {
                return;
            }

            $routePrefix = $user->isOwner() ? 'owner' : 'karyawan';

            $view->with([
                'notificationUnreadCount' => $user->unreadNotifications()->count(),
                'recentNotifications' => $user->notifications()
                    ->orderByDesc('created_at')
                    ->orderByDesc('id')
                    ->limit(5)
                    ->get(),
                'notificationIndexRoute' => $routePrefix.'.notifikasi.index',
                'notificationOpenRoute' => $routePrefix.'.notifikasi.open',
                'notificationReadRoute' => $routePrefix.'.notifikasi.read',
                'notificationReadAllRoute' => $routePrefix.'.notifikasi.read-all',
            ]);
        });

        RateLimiter::for('auth-login', function (Request $request) {
            $email = Str::lower(trim((string) $request->input('email')));
            $ipAddress = $request->ip() ?? 'unknown';
            $identityAndIp = hash('sha256', $email.'|'.$ipAddress);

            return [
                Limit::perMinutes(15, 5)->by('auth-login:identity-ip:'.$identityAndIp),
                Limit::perMinutes(15, 30)->by('auth-login:ip:'.hash('sha256', $ipAddress)),
            ];
        });
    }
}
