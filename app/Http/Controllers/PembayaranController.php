<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PembayaranController extends Controller
{
    /**
     * Membuat transaksi pembayaran Midtrans.
     */
    public function bayar(
        Pesanan $pesanan,
        MidtransService $midtrans
    ): RedirectResponse {
        abort_unless(
            (int) $pesanan->user_id === (int) Auth::id(),
            404
        );

        if ($pesanan->status === 'dibayar') {
            return redirect()
                ->route('pesanan.show', $pesanan)
                ->with('success', 'Pesanan ini sudah dibayar.');
        }

        if ($pesanan->status !== 'menunggu_pembayaran') {
            return redirect()
                ->route('pesanan.show', $pesanan)
                ->with('error', 'Pesanan ini tidak dapat dibayar.');
        }

        if ($pesanan->payment_status === 'settlement') {
            return redirect()
                ->route('pesanan.show', $pesanan)
                ->with('error', 'Status pembayaran sedang diverifikasi.');
        }

        $openPaymentStatuses = ['pending', 'capture', 'authorize'];

        if (
            in_array($pesanan->payment_status, $openPaymentStatuses, true) &&
            filled($pesanan->payment_url)
        ) {
            return redirect()->away($pesanan->payment_url);
        }

        $pelanggan = Auth::user();

        if (! $pelanggan) {
            return redirect()
                ->route('pelanggan.login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $pesanan->load('items');

        if ($pesanan->items->isEmpty()) {
            return $this->paymentError($pesanan, 'Pesanan tidak memiliki item.');
        }

        $totalCents = $this->amountToCents($pesanan->total_harga);

        if ($totalCents === null || $totalCents < 100 || $totalCents % 100 !== 0) {
            return $this->paymentError(
                $pesanan,
                'Total pesanan tidak valid untuk pembayaran Midtrans.'
            );
        }

        $itemDetails = [];
        $itemsTotalCents = 0;

        foreach ($pesanan->items as $item) {
            $unitPriceCents = $this->amountToCents($item->harga_satuan);
            $subtotalCents = $this->amountToCents($item->subtotal);
            $quantity = (int) $item->jumlah;

            if (
                $unitPriceCents === null ||
                $subtotalCents === null ||
                $quantity < 1 ||
                $unitPriceCents < 100 ||
                $unitPriceCents % 100 !== 0 ||
                $unitPriceCents > intdiv(PHP_INT_MAX, $quantity) ||
                $subtotalCents !== $unitPriceCents * $quantity ||
                $subtotalCents > PHP_INT_MAX - $itemsTotalCents
            ) {
                return $this->paymentError(
                    $pesanan,
                    'Rincian harga pesanan tidak valid untuk pembayaran Midtrans.'
                );
            }

            $itemsTotalCents += $subtotalCents;
            $itemDetails[] = [
                'id' => (string) $item->id,
                'price' => intdiv($unitPriceCents, 100),
                'quantity' => $quantity,
                'name' => mb_substr((string) $item->nama_produk, 0, 50),
            ];
        }

        if ($itemsTotalCents !== $totalCents) {
            return $this->paymentError(
                $pesanan,
                'Jumlah rincian item tidak sama dengan total pesanan.'
            );
        }

        $baseOrderId = 'BM-'.$pesanan->id.'-'.substr(
            hash('sha256', $pesanan->kode_pesanan),
            0,
            12
        );
        $orderId = $pesanan->midtrans_order_id ?: $baseOrderId;

        if (
            in_array(
                $pesanan->payment_status,
                ['deny', 'cancel', 'expire', 'failure'],
                true
            )
        ) {
            $orderId = 'BM-'.$pesanan->id.'-'.substr(
                hash(
                    'sha256',
                    $orderId.'|'.$pesanan->payment_status
                ),
                0,
                12
            );
        }

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => intdiv($totalCents, 100),
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => mb_substr(
                    (string) ($pelanggan->name ?: 'Pelanggan'),
                    0,
                    50
                ),
                'email' => (string) $pelanggan->email,
            ],
            'callbacks' => [
                'finish' => route('pesanan.show', $pesanan),
            ],
        ];

        try {
            $transaction = $midtrans->createTransaction($params);
            $redirectUrl = $transaction->redirect_url ?? null;
            $redirectHost = is_string($redirectUrl)
                ? parse_url($redirectUrl, PHP_URL_HOST)
                : null;

            if (
                ! is_string($redirectUrl) ||
                ! filter_var($redirectUrl, FILTER_VALIDATE_URL) ||
                parse_url($redirectUrl, PHP_URL_SCHEME) !== 'https' ||
                $redirectHost !== 'app.sandbox.midtrans.com'
            ) {
                Log::error('Midtrans returned an invalid Sandbox payment URL.', [
                    'pesanan_id' => $pesanan->id,
                ]);

                return $this->paymentError(
                    $pesanan,
                    'Pembayaran belum dapat dibuat. Silakan coba lagi.'
                );
            }

            $saved = DB::transaction(function () use (
                $pesanan,
                $orderId,
                $redirectUrl
            ): bool {
                $lockedOrder = Pesanan::whereKey($pesanan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedOrder->status !== 'menunggu_pembayaran') {
                    return false;
                }

                $lockedOrder->update([
                    'midtrans_order_id' => $orderId,
                    'payment_url' => $redirectUrl,
                    'payment_status' => 'pending',
                ]);

                return true;
            });

            if (! $saved) {
                return redirect()
                    ->route('pesanan.show', $pesanan)
                    ->with('error', 'Pesanan telah berubah dan tidak dapat dibayar.');
            }

            return redirect()->away($redirectUrl);
        } catch (\Throwable $exception) {
            Log::error('Gagal membuat pembayaran Midtrans.', array_merge(
                [
                    'pesanan_id' => $pesanan->id,
                    'midtrans_config' => MidtransService::safeConfigurationDiagnostics(),
                ],
                MidtransService::safeExceptionLogContext($exception)
            ));

            return redirect()
                ->route('pesanan.show', $pesanan)
                ->with(
                    'error',
                    'Pembayaran belum dapat dibuat. Silakan coba lagi.'
                );
        }
    }

    /**
     * Menerima notifikasi pembayaran dari Midtrans.
     */
    public function notifikasi(
        Request $request,
        MidtransService $midtrans
    ): JsonResponse {
        $validator = Validator::make($request->all(), [
            'order_id' => ['required', 'string', 'max:100'],
            'status_code' => ['required', 'string', 'max:3', 'regex:/^\d+$/'],
            'gross_amount' => ['required', 'numeric', 'min:0'],
            'signature_key' => ['required', 'string', 'size:128', 'regex:/^[a-fA-F0-9]+$/'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Format notifikasi tidak valid.',
            ], 422);
        }

        $data = $validator->validated();
        $grossAmount = (string) $data['gross_amount'];

        try {
            if (! $midtrans->verifyNotificationSignature(
                $data['order_id'],
                $data['status_code'],
                $grossAmount,
                $data['signature_key']
            )) {
                return response()->json([
                    'message' => 'Signature notifikasi tidak valid.',
                ], 403);
            }

            $pesanan = Pesanan::where(
                'midtrans_order_id',
                $data['order_id']
            )->first();

            if (! $pesanan) {
                return response()->json([
                    'message' => 'Pesanan tidak ditemukan.',
                ], 404);
            }

            $status = (array) $midtrans->transactionStatus($data['order_id']);
            $authoritativeAmount = $this->amountToCents(
                $status['gross_amount'] ?? null
            );
            $notificationAmount = $this->amountToCents($grossAmount);
            $orderAmount = $this->amountToCents($pesanan->total_harga);

            if (
                ($status['order_id'] ?? null) !== $data['order_id'] ||
                $authoritativeAmount === null ||
                $notificationAmount === null ||
                $orderAmount === null ||
                $authoritativeAmount !== $notificationAmount ||
                $authoritativeAmount !== $orderAmount
            ) {
                Log::warning('Data status transaksi Midtrans tidak cocok.', [
                    'pesanan_id' => $pesanan->id,
                ]);

                return response()->json([
                    'message' => 'Data transaksi tidak cocok.',
                ], 422);
            }

            $transactionStatus = (string) ($status['transaction_status'] ?? '');
            $supportedStatuses = [
                'pending',
                'authorize',
                'capture',
                'settlement',
                'deny',
                'cancel',
                'expire',
                'failure',
                'refund',
                'partial_refund',
                'chargeback',
                'partial_chargeback',
            ];

            if (! in_array($transactionStatus, $supportedStatuses, true)) {
                return response()->json([
                    'message' => 'Status transaksi tidak didukung.',
                ], 422);
            }

            $fraudStatus = $status['fraud_status'] ?? null;
            $processed = DB::transaction(function () use (
                $pesanan,
                $data,
                $status,
                $transactionStatus,
                $fraudStatus
            ): bool {
                $order = Pesanan::whereKey($pesanan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($order->midtrans_order_id !== $data['order_id']) {
                    return false;
                }

                $reversalStatuses = [
                    'refund',
                    'partial_refund',
                    'chargeback',
                    'partial_chargeback',
                ];

                if (
                    ! in_array($transactionStatus, $reversalStatuses, true) &&
                    (
                        $order->payment_status === 'settlement' ||
                        $order->status === 'dibayar' ||
                        $order->payment_status === 'refund'
                    )
                ) {
                    return true;
                }

                $order->midtrans_transaction_id =
                    isset($status['transaction_id'])
                        ? (string) $status['transaction_id']
                        : $order->midtrans_transaction_id;
                $order->payment_type =
                    $status['payment_type'] ?? $order->payment_type;
                $order->payment_status = $transactionStatus;

                $isPaid = $transactionStatus === 'settlement' ||
                    (
                        $transactionStatus === 'capture' &&
                        $fraudStatus === 'accept'
                    );

                if ($order->status === 'dibatalkan') {
                    if ($isPaid) {
                        Log::warning(
                            'Pembayaran terverifikasi untuk pesanan yang telah dibatalkan.',
                            ['pesanan_id' => $order->id]
                        );
                    }
                } elseif ($isPaid) {
                    $order->status = 'dibayar';
                    $order->paid_at = $order->paid_at ?? now();
                }

                $order->save();

                return true;
            });

            if (! $processed) {
                return response()->json([
                    'message' => 'ID transaksi tidak lagi aktif untuk pesanan.',
                ], 409);
            }

            return response()->json([
                'message' => 'OK',
            ]);
        } catch (\Throwable $exception) {
            Log::error('Gagal memproses notifikasi Midtrans.', array_merge(
                ['order_id' => $data['order_id']],
                MidtransService::safeExceptionLogContext($exception)
            ));

            return response()->json([
                'message' => 'Notifikasi belum dapat diproses.',
            ], 500);
        }
    }

    private function amountToCents(mixed $amount): ?int
    {
        if (! is_string($amount) && ! is_int($amount)) {
            return null;
        }

        $amount = trim((string) $amount);

        if (! preg_match('/^\d+(?:\.\d{1,2})?$/D', $amount)) {
            return null;
        }

        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');
        $whole = ltrim($whole, '0') ?: '0';

        if (strlen($whole) > 12) {
            return null;
        }

        return ((int) $whole * 100) + (int) str_pad($fraction, 2, '0');
    }

    private function paymentError(
        Pesanan $pesanan,
        string $message
    ): RedirectResponse {
        return redirect()
            ->route('pesanan.show', $pesanan)
            ->with('error', $message);
    }
}
