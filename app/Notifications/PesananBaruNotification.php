<?php

namespace App\Notifications;

use App\Models\Pesanan;
use Illuminate\Notifications\Notification;

class PesananBaruNotification extends Notification
{
    public const TYPE = 'pesanan_baru';

    public function __construct(public Pesanan $pesanan) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function databaseType(object $notifiable): string
    {
        return self::TYPE;
    }

    /**
     * @return array<string, int|string|null>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'order_id' => $this->pesanan->id,
            'kode_pesanan' => $this->pesanan->kode_pesanan,
            'nama_pelanggan' => $this->pesanan->pelanggan?->name ?? 'Pelanggan',
            'total_harga' => (string) $this->pesanan->total_harga,
            'payment_status' => $this->pesanan->payment_status,
            'tanggal_pesanan' => $this->pesanan->created_at?->format('d/m/Y H:i'),
        ];
    }
}
