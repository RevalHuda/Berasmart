<?php

namespace App\Services;

use App\Models\Pesanan;
use App\Models\User;

class WhatsAppOrderLinkService
{
    /**
     * @return array<int, array{label: string, number: string, url: string}>
     */
    public function linksFor(Pesanan $pesanan, User $user): array
    {
        $detailRoute = $user->isOwner()
            ? 'owner.pesanan.show'
            : 'karyawan.pesanan.show';
        $configuredNumbers = $user->isOwner()
            ? [config('services.whatsapp.owner_number')]
            : explode(',', (string) config('services.whatsapp.karyawan_numbers', ''));
        $message = implode("\n", [
            'Pesanan baru BerasMart',
            'Kode pesanan: '.$pesanan->kode_pesanan,
            'Nama pelanggan: '.($pesanan->pelanggan?->name ?? 'Pelanggan'),
            'Total belanja: Rp '.number_format((float) $pesanan->total_harga, 0, ',', '.'),
            'Status pembayaran: '.(
                $pesanan->payment_status
                    ? ucwords(str_replace('_', ' ', $pesanan->payment_status))
                    : 'Belum dimulai'
            ),
            'Tanggal pesanan: '.$pesanan->created_at?->format('d/m/Y H:i'),
            'Detail pesanan: '.route($detailRoute, $pesanan),
        ]);
        $links = [];

        foreach ($configuredNumbers as $index => $configuredNumber) {
            if (! is_string($configuredNumber)) {
                continue;
            }

            $number = $this->normalizeNumber($configuredNumber);

            if ($number === null || isset($links[$number])) {
                continue;
            }

            $links[$number] = [
                'label' => $user->isOwner() ? 'Owner' : 'Karyawan '.($index + 1),
                'number' => $number,
                'url' => 'https://wa.me/'.$number.'?text='.rawurlencode($message),
            ];
        }

        return array_values($links);
    }

    private function normalizeNumber(string $number): ?string
    {
        $number = preg_replace('/\D+/', '', $number) ?? '';

        if (str_starts_with($number, '00')) {
            $number = substr($number, 2);
        } elseif (str_starts_with($number, '0')) {
            $number = '62'.substr($number, 1);
        }

        if (strlen($number) < 8 || strlen($number) > 15) {
            return null;
        }

        return $number;
    }
}
