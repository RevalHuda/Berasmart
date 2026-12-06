@extends($layout)

@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi Pesanan')
@section('page-description', 'Pesanan pelanggan terbaru untuk operasional toko.')

@section('content')
    <main class="notifications-page">
        <section class="notifications-panel">
            <div class="notifications-heading">
                <h2>Notifikasi Pesanan</h2>
                @if ($unreadCount > 0)
                    <form action="{{ route($notificationReadAllRoute) }}" method="POST">
                        @csrf
                        <button class="notification-action" type="submit">Tandai semua sudah dibaca</button>
                    </form>
                @endif
            </div>

            @forelse ($notifications as $notification)
                <article class="notification-row {{ $notification->read_at === null ? 'unread' : '' }}">
                    <div class="notification-row-content">
                        <a href="{{ route($notificationOpenRoute, $notification->id) }}">
                            {{ $notification->data['kode_pesanan'] ?? 'Pesanan baru' }}
                        </a>
                        <span>Nama pelanggan: {{ $notification->data['nama_pelanggan'] ?? 'Pelanggan' }}</span>
                        <span>Total pesanan: Rp {{ number_format((float) ($notification->data['total_harga'] ?? 0), 0, ',', '.') }}</span>
                        <span>Status pembayaran: {{ ($notification->data['payment_status'] ?? null) ? ucwords(str_replace('_', ' ', $notification->data['payment_status'])) : 'Belum dimulai' }}</span>
                        <time>{{ $notification->data['tanggal_pesanan'] ?? $notification->created_at?->format('d/m/Y H:i') }}</time>
                    </div>

                    @if ($notification->read_at === null)
                        <form action="{{ route($notificationReadRoute, $notification->id) }}" method="POST">
                            @csrf
                            <button class="notification-row-action" type="submit">Tandai sudah dibaca</button>
                        </form>
                    @endif
                </article>
            @empty
                <p class="notification-empty-page">Belum ada notifikasi pesanan.</p>
            @endforelse
        </section>

        {{ $notifications->links() }}
    </main>
@endsection
