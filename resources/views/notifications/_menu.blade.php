<details class="notification-menu">
    <summary aria-label="Notifikasi, {{ $notificationUnreadCount }} belum dibaca">
        <svg class="notification-bell" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 21h4" />
        </svg>
        @if ($notificationUnreadCount > 0)
            <span class="notification-badge">{{ $notificationUnreadCount > 99 ? '99+' : $notificationUnreadCount }}</span>
        @endif
    </summary>

    <div class="notification-dropdown">
        <div class="notification-dropdown-heading">
            <strong>Notifikasi terbaru</strong>
            @if ($notificationUnreadCount > 0)
                <form action="{{ route($notificationReadAllRoute) }}" method="POST">
                    @csrf
                    <button type="submit">Tandai semua dibaca</button>
                </form>
            @endif
        </div>

        <div class="notification-dropdown-list">
            @forelse ($recentNotifications as $notification)
                <a
                    class="notification-dropdown-item {{ $notification->read_at === null ? 'unread' : '' }}"
                    href="{{ route($notificationOpenRoute, $notification->id) }}"
                >
                    <strong>{{ $notification->data['kode_pesanan'] ?? 'Pesanan baru' }}</strong>
                    <span>{{ $notification->data['nama_pelanggan'] ?? 'Pelanggan' }} · Rp {{ number_format((float) ($notification->data['total_harga'] ?? 0), 0, ',', '.') }}</span>
                    <span>Status pembayaran: {{ ($notification->data['payment_status'] ?? null) ? ucwords(str_replace('_', ' ', $notification->data['payment_status'])) : 'Belum dimulai' }}</span>
                    <time>{{ $notification->data['tanggal_pesanan'] ?? $notification->created_at?->format('d/m/Y H:i') }}</time>
                </a>
            @empty
                <p class="notification-empty">Belum ada notifikasi pesanan.</p>
            @endforelse
        </div>

        <div class="notification-dropdown-footer">
            <a href="{{ route($notificationIndexRoute) }}">Lihat Semua</a>
        </div>
    </div>
</details>

<script>
    (() => {
        const menus = document.querySelectorAll('.notification-menu');

        const keepDropdownInViewport = (menu) => {
            const dropdown = menu.querySelector('.notification-dropdown');

            if (!dropdown) {
                return;
            }

            menu.style.setProperty('--notification-shift-x', '0px');

            const bounds = dropdown.getBoundingClientRect();
            const viewportPadding = 12;
            const horizontalShift = bounds.left < viewportPadding
                ? viewportPadding - bounds.left
                : bounds.right > window.innerWidth - viewportPadding
                    ? window.innerWidth - viewportPadding - bounds.right
                    : 0;

            menu.style.setProperty('--notification-shift-x', `${horizontalShift}px`);
        };

        menus.forEach((menu) => {
            menu.addEventListener('toggle', () => {
                if (menu.open) {
                    window.requestAnimationFrame(() => keepDropdownInViewport(menu));
                } else {
                    menu.style.removeProperty('--notification-shift-x');
                }
            });

            window.addEventListener('resize', () => {
                if (menu.open) {
                    keepDropdownInViewport(menu);
                }
            });

            window.addEventListener('scroll', () => {
                if (menu.open) {
                    keepDropdownInViewport(menu);
                }
            }, true);
        });
    })();
</script>
