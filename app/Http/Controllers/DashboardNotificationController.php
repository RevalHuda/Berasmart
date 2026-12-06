<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\User;
use App\Notifications\PesananBaruNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardNotificationController extends Controller
{
    public function ownerIndex(): View
    {
        $user = Auth::user();
        abort_unless($user instanceof User && $user->isOwner(), 403);

        return $this->index($user, 'layouts.owner', 'owner');
    }

    public function karyawanIndex(): View
    {
        $user = Auth::user();
        abort_unless($user instanceof User && $user->isKaryawanToko(), 403);

        return $this->index($user, 'layouts.karyawan', 'karyawan');
    }

    public function ownerOpen(string $notification): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user instanceof User && $user->isOwner(), 403);

        return $this->open($user, $notification, 'owner.pesanan.show');
    }

    public function karyawanOpen(string $notification): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user instanceof User && $user->isKaryawanToko(), 403);

        return $this->open($user, $notification, 'karyawan.pesanan.show');
    }

    public function ownerRead(string $notification): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user instanceof User && $user->isOwner(), 403);

        return $this->read($user, $notification, 'owner.notifikasi.index');
    }

    public function karyawanRead(string $notification): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user instanceof User && $user->isKaryawanToko(), 403);

        return $this->read($user, $notification, 'karyawan.notifikasi.index');
    }

    public function ownerReadAll(): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user instanceof User && $user->isOwner(), 403);

        return $this->readAll($user, 'owner.notifikasi.index');
    }

    public function karyawanReadAll(): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user instanceof User && $user->isKaryawanToko(), 403);

        return $this->readAll($user, 'karyawan.notifikasi.index');
    }

    private function index(User $user, string $layout, string $routePrefix): View
    {
        $notifications = $user->notifications()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20);
        $unreadCount = $user->unreadNotifications()->count();

        return view('notifications.index', [
            'layout' => $layout,
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
            'notificationOpenRoute' => $routePrefix.'.notifikasi.open',
            'notificationReadRoute' => $routePrefix.'.notifikasi.read',
            'notificationReadAllRoute' => $routePrefix.'.notifikasi.read-all',
        ]);
    }

    private function open(User $user, string $notificationId, string $detailRoute): RedirectResponse
    {
        $pesanan = DB::transaction(function () use ($user, $notificationId): Pesanan {
            $notification = $this->ownedNotification($user, $notificationId);
            abort_unless($this->isOrderNotification($notification), 404);

            $orderId = $this->orderIdFrom($notification);
            $pesanan = Pesanan::findOrFail($orderId);

            $this->markOrderNotificationsAsRead($orderId);

            return $pesanan;
        });

        return redirect()->route($detailRoute, $pesanan);
    }

    private function read(User $user, string $notificationId, string $indexRoute): RedirectResponse
    {
        DB::transaction(function () use ($user, $notificationId): void {
            $notification = $this->ownedNotification($user, $notificationId);

            if ($this->isOrderNotification($notification)) {
                $this->markOrderNotificationsAsRead($this->orderIdFrom($notification));

                return;
            }

            $notification->markAsRead();
        });

        return redirect()->route($indexRoute);
    }

    private function readAll(User $user, string $indexRoute): RedirectResponse
    {
        DB::transaction(function (): void {
            $internalUserIds = User::query()
                ->whereIn('role', [
                    User::ROLE_OWNER,
                    User::ROLE_ADMIN_LEGACY,
                    User::ROLE_KARYAWAN_TOKO,
                ])
                ->pluck('id');

            $this->internalOrderNotificationsQuery($internalUserIds)
                ->whereNull('read_at')
                ->update([
                    'read_at' => now(),
                    'updated_at' => now(),
                ]);
        });

        return redirect()->route($indexRoute);
    }

    private function markOrderNotificationsAsRead(int $orderId): void
    {
        $internalUserIds = User::query()
            ->whereIn('role', [
                User::ROLE_OWNER,
                User::ROLE_ADMIN_LEGACY,
                User::ROLE_KARYAWAN_TOKO,
            ])
            ->pluck('id');

        $this->internalOrderNotificationsQuery($internalUserIds)
            ->where(function (Builder $query) use ($orderId): void {
                $query->where(function (Builder $query) use ($orderId): void {
                    $query->where('type', PesananBaruNotification::TYPE)
                        ->where('data->order_id', $orderId);
                })->orWhere(function (Builder $query) use ($orderId): void {
                    $query->where('type', PesananBaruNotification::class)
                        ->where('data->pesanan_id', $orderId);
                });
            })
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
                'updated_at' => now(),
            ]);
    }

    private function orderIdFrom(DatabaseNotification $notification): int
    {
        $orderId = $notification->data['order_id']
            ?? ($notification->type === PesananBaruNotification::class
                ? ($notification->data['pesanan_id'] ?? null)
                : null);
        abort_unless(
            is_int($orderId) || (is_string($orderId) && ctype_digit($orderId)),
            404,
        );

        return (int) $orderId;
    }

    private function isOrderNotification(DatabaseNotification $notification): bool
    {
        return in_array($notification->type, [
            PesananBaruNotification::TYPE,
            PesananBaruNotification::class,
        ], true);
    }

    /**
     * @param  Collection<int, int|string>  $internalUserIds
     * @return Builder<DatabaseNotification>
     */
    private function internalOrderNotificationsQuery(Collection $internalUserIds): Builder
    {
        return DatabaseNotification::query()
            ->whereIn('type', [
                PesananBaruNotification::TYPE,
                PesananBaruNotification::class,
            ])
            ->where('notifiable_type', (new User)->getMorphClass())
            ->whereIn('notifiable_id', $internalUserIds);
    }

    private function ownedNotification(User $user, string $notificationId): DatabaseNotification
    {
        return $user->notifications()->whereKey($notificationId)->firstOrFail();
    }
}
