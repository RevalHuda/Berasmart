<?php

namespace Tests\Feature;

use App\Models\PergerakanStok;
use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use App\Models\TransaksiPenjualan;
use App\Models\User;
use App\Notifications\PesananBaruNotification;
use App\Services\MidtransService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class PembayaranMidtransTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'midtrans.server_key' => 'SB-Mid-server-test-key',
            'midtrans.client_key' => 'SB-Mid-client-test-key',
            'midtrans.is_production' => false,
        ]);
    }

    public function test_service_initializes_every_sdk_setting_for_sandbox(): void
    {
        $service = new MidtransService;

        $service->configureSdk();

        $this->assertSame('SB-Mid-server-test-key', Config::$serverKey);
        $this->assertSame('SB-Mid-client-test-key', Config::$clientKey);
        $this->assertFalse(Config::$isProduction);
        $this->assertSame(
            route('midtrans.notifikasi'),
            Config::$overrideNotifUrl
        );
    }

    public function test_service_uses_configured_public_notification_url(): void
    {
        config([
            'midtrans.notification_url' => 'https://berasmart-tunnel.example/midtrans/notifikasi',
        ]);

        (new MidtransService)->configureSdk();

        $this->assertSame(
            'https://berasmart-tunnel.example/midtrans/notifikasi',
            Config::$overrideNotifUrl
        );
    }

    public function test_service_rejects_non_https_notification_url(): void
    {
        config([
            'midtrans.notification_url' => 'http://berasmart.example/midtrans/notifikasi',
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            'Midtrans notification URL must be a publicly reachable HTTPS URL ending in /midtrans/notifikasi.'
        );

        (new MidtransService)->configureSdk();
    }

    public function test_service_refuses_production_configuration(): void
    {
        config(['midtrans.is_production' => true]);

        $this->expectException(RuntimeException::class);

        (new MidtransService)->configureSdk();
    }

    public function test_service_refuses_production_key_formats_in_sandbox_mode(): void
    {
        config([
            'midtrans.server_key' => 'Mid-server-private-production-key',
            'midtrans.client_key' => 'Mid-client-private-production-key',
            'midtrans.is_production' => false,
        ]);

        try {
            (new MidtransService)->configureSdk();
            $this->fail('Production-format credentials must not be sent to Sandbox.');
        } catch (RuntimeException $exception) {
            $this->assertSame(
                'Production Midtrans credentials cannot be used with Sandbox.',
                $exception->getMessage()
            );
        }

        $diagnostics = MidtransService::safeConfigurationDiagnostics();

        $this->assertSame('production', $diagnostics['server_key_environment']);
        $this->assertSame('production', $diagnostics['client_key_environment']);
        $this->assertTrue($diagnostics['server_key_configured']);
        $this->assertTrue($diagnostics['client_key_configured']);
        $this->assertTrue($diagnostics['sandbox_active']);
        $this->assertStringNotContainsString(
            'private-production-key',
            json_encode($diagnostics, JSON_THROW_ON_ERROR)
        );
    }

    public function test_configuration_diagnostics_report_sandbox_key_and_sdk_match_without_key_values(): void
    {
        $service = new MidtransService;

        $service->configureSdk();
        $diagnostics = MidtransService::safeConfigurationDiagnostics();

        $this->assertSame('sandbox', $diagnostics['server_key_environment']);
        $this->assertSame('sandbox', $diagnostics['client_key_environment']);
        $this->assertSame(
            'https://app.sandbox.midtrans.com/snap/v1',
            $diagnostics['snap_endpoint']
        );
        $this->assertTrue($diagnostics['server_key_sdk_matches']);
        $this->assertTrue($diagnostics['client_key_sdk_matches']);
        $this->assertFalse($diagnostics['server_key_has_outer_whitespace']);
        $this->assertFalse($diagnostics['client_key_has_outer_whitespace']);
        $this->assertTrue($diagnostics['sandbox_active']);
        $this->assertStringNotContainsString(
            'SB-Mid-server-test-key',
            json_encode($diagnostics, JSON_THROW_ON_ERROR)
        );
    }

    public function test_sandbox_api_exception_logs_http_status_and_only_safe_response_message(): void
    {
        $exception = new RuntimeException(
            'Midtrans API is returning API error. HTTP status code: 401 '
                .'API response: {"error":"Unauthorized",'
                .'"server_key":"SB-Mid-server-test-key",'
                .'"token":"sensitive-response-token"}',
            401
        );

        $context = MidtransService::safeExceptionLogContext($exception);

        $this->assertSame(401, $context['midtrans_http_status']);
        $this->assertSame('Unauthorized', $context['midtrans_response_message']);
        $this->assertStringContainsString(
            'API response: [details omitted]',
            $context['exception_message']
        );
        $this->assertStringNotContainsString(
            'SB-Mid-server-test-key',
            json_encode($context, JSON_THROW_ON_ERROR)
        );
        $this->assertStringNotContainsString(
            'sensitive-response-token',
            json_encode($context, JSON_THROW_ON_ERROR)
        );
    }

    public function test_service_verifies_midtrans_signature_without_exposing_the_key(): void
    {
        $grossAmount = '50000.00';
        $signature = hash(
            'sha512',
            'BM-SIGNATURE-1'.'200'.$grossAmount.'SB-Mid-server-test-key'
        );
        $service = new MidtransService;

        $this->assertTrue($service->verifyNotificationSignature(
            'BM-SIGNATURE-1',
            '200',
            $grossAmount,
            $signature
        ));
        $this->assertFalse($service->verifyNotificationSignature(
            'BM-SIGNATURE-1',
            '200',
            $grossAmount,
            str_repeat('a', 128)
        ));
    }

    public function test_valid_order_builds_exact_snap_parameters_and_redirects_to_sandbox(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, ['total_harga' => '50000.00']);
        $item = $this->item($order, [
            'jumlah' => 2,
            'harga_satuan' => '25000.00',
            'subtotal' => '50000.00',
        ]);
        $service = $this->mock(MidtransService::class);

        $service->shouldReceive('createTransaction')
            ->once()
            ->withArgs(function (array $parameters) use ($customer, $item, $order): bool {
                $this->assertSame(
                    50000,
                    $parameters['transaction_details']['gross_amount']
                );
                $this->assertSame(
                    'BM-'.$order->id.'-'.substr(
                        hash('sha256', $order->kode_pesanan),
                        0,
                        12
                    ),
                    $parameters['transaction_details']['order_id']
                );
                $this->assertSame([
                    [
                        'id' => (string) $item->id,
                        'price' => 25000,
                        'quantity' => 2,
                        'name' => 'Beras Test',
                    ],
                ], $parameters['item_details']);
                $this->assertSame($customer->name, $parameters['customer_details']['first_name']);
                $this->assertSame($customer->email, $parameters['customer_details']['email']);
                $this->assertSame(
                    route('pesanan.show', $order),
                    $parameters['callbacks']['finish']
                );

                return true;
            })
            ->andReturn((object) [
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v1/test-token',
            ]);

        $this->actingAs($customer)
            ->post(route('pesanan.bayar', $order))
            ->assertRedirect('https://app.sandbox.midtrans.com/snap/v1/test-token');

        $this->assertDatabaseHas('pesanans', [
            'id' => $order->id,
            'payment_status' => 'pending',
            'payment_url' => 'https://app.sandbox.midtrans.com/snap/v1/test-token',
        ]);
    }

    public function test_payment_rejects_item_total_mismatch_without_rounding_or_calling_midtrans(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, ['total_harga' => '50001.00']);
        $this->item($order, [
            'jumlah' => 2,
            'harga_satuan' => '25000.00',
            'subtotal' => '50000.00',
        ]);
        $service = $this->mock(MidtransService::class);
        $service->shouldNotReceive('createTransaction');

        $this->actingAs($customer)
            ->from(route('pesanan.show', $order))
            ->post(route('pesanan.bayar', $order))
            ->assertRedirect(route('pesanan.show', $order))
            ->assertSessionHas(
                'error',
                'Jumlah rincian item tidak sama dengan total pesanan.'
            );

        $this->assertDatabaseHas('pesanans', [
            'id' => $order->id,
            'total_harga' => '50001.00',
            'payment_url' => null,
        ]);
    }

    public function test_payment_rejects_fractional_rupiah_instead_of_rounding_it(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, ['total_harga' => '25000.50']);
        $this->item($order, [
            'jumlah' => 1,
            'harga_satuan' => '25000.50',
            'subtotal' => '25000.50',
        ]);
        $service = $this->mock(MidtransService::class);
        $service->shouldNotReceive('createTransaction');

        $this->actingAs($customer)
            ->from(route('pesanan.show', $order))
            ->post(route('pesanan.bayar', $order))
            ->assertRedirect(route('pesanan.show', $order))
            ->assertSessionHas(
                'error',
                'Total pesanan tidak valid untuk pembayaran Midtrans.'
            );

        $this->assertSame('25000.50', $order->fresh()->total_harga);
    }

    public function test_missing_sdk_credentials_return_a_generic_error_without_exposing_secrets(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, ['total_harga' => '50000.00']);
        $this->item($order, [
            'jumlah' => 1,
            'harga_satuan' => '50000.00',
            'subtotal' => '50000.00',
        ]);
        $privateTestValue = 'SB-Mid-server-private-test-value';
        config([
            'midtrans.server_key' => $privateTestValue,
            'midtrans.client_key' => null,
        ]);

        $response = $this->actingAs($customer)
            ->from(route('pesanan.show', $order))
            ->post(route('pesanan.bayar', $order))
            ->assertRedirect(route('pesanan.show', $order))
            ->assertSessionHas(
                'error',
                'Pembayaran belum dapat dibuat. Silakan coba lagi.'
            );

        $this->assertStringNotContainsString(
            $privateTestValue,
            $response->getContent()
        );
        $this->assertNull($order->fresh()->payment_url);
    }

    public function test_payment_exception_is_logged_with_sanitized_details_and_kept_generic_for_customer(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, ['total_harga' => '50000.00']);
        $this->item($order, [
            'jumlah' => 1,
            'harga_satuan' => '50000.00',
            'subtotal' => '50000.00',
        ]);
        $service = $this->mock(MidtransService::class);
        $service->shouldReceive('createTransaction')
            ->once()
            ->andThrow(new RuntimeException(
                'Midtrans API error HTTP status code: 401 '
                    .'API response: {"error":"Unauthorized",'
                    .'"server_key":"SB-Mid-server-test-key",'
                    .'"client_key":"SB-Mid-client-test-key",'
                    .'"password":"private-password",'
                    .'"status_message":"Transaction declined"} '
                    .'Authorization: Basic private-header-value',
                401
            ));
        Log::spy();

        $this->actingAs($customer)
            ->from(route('pesanan.show', $order))
            ->post(route('pesanan.bayar', $order))
            ->assertRedirect(route('pesanan.show', $order))
            ->assertSessionHas(
                'error',
                'Pembayaran belum dapat dibuat. Silakan coba lagi.'
            );

        Log::shouldHaveReceived('error')
            ->once()
            ->with(
                'Gagal membuat pembayaran Midtrans.',
                Mockery::on(function (array $context) use ($order): bool {
                    $this->assertSame($order->id, $context['pesanan_id']);
                    $this->assertSame(
                        RuntimeException::class,
                        $context['exception_class']
                    );
                    $this->assertSame(401, $context['exception_code']);
                    $this->assertSame(401, $context['midtrans_http_status']);
                    $this->assertStringContainsString(
                        'Unauthorized',
                        (string) $context['midtrans_response_message']
                    );

                    foreach ([
                        'private-header-value',
                        'SB-Mid-server-test-key',
                        'SB-Mid-client-test-key',
                        'private-password',
                        'private-header-value',
                    ] as $secret) {
                        $this->assertStringNotContainsString(
                            $secret,
                            json_encode($context, JSON_THROW_ON_ERROR)
                        );
                    }

                    return true;
                })
            );

        $this->assertNull($order->fresh()->payment_url);
        $this->assertSame('menunggu_pembayaran', $order->fresh()->status);
        $this->assertSame('50000.00', $order->fresh()->total_harga);
    }

    public function test_other_customer_cannot_create_a_payment_for_an_order(): void
    {
        $owner = $this->customer();
        $otherCustomer = $this->customer();
        $order = $this->order($owner, ['total_harga' => '50000.00']);
        $service = $this->mock(MidtransService::class);
        $service->shouldNotReceive('createTransaction');

        $this->actingAs($otherCustomer)
            ->post(route('pesanan.bayar', $order))
            ->assertNotFound();
    }

    #[DataProvider('unpaidTransactionStatuses')]
    public function test_notification_maps_server_verified_status_safely(
        string $transactionStatus,
        ?string $fraudStatus,
        string $expectedOrderStatus
    ): void {
        $customer = $this->customer();
        $order = $this->order($customer, [
            'total_harga' => '50000.00',
            'midtrans_order_id' => 'BM-STATUS-1',
            'payment_status' => 'pending',
        ]);
        $service = $this->mock(MidtransService::class);
        $service->shouldReceive('verifyNotificationSignature')
            ->once()
            ->with('BM-STATUS-1', '200', '50000.00', str_repeat('a', 128))
            ->andReturn(true);
        $service->shouldReceive('transactionStatus')
            ->once()
            ->with('BM-STATUS-1')
            ->andReturn((object) [
                'order_id' => 'BM-STATUS-1',
                'status_code' => '200',
                'gross_amount' => '50000.00',
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
                'transaction_id' => 'transaction-123',
                'payment_type' => 'bank_transfer',
            ]);

        $this->post(route('midtrans.notifikasi'), $this->notificationData('BM-STATUS-1'))
            ->assertOk()
            ->assertExactJson(['message' => 'OK']);

        $this->assertDatabaseHas('pesanans', [
            'id' => $order->id,
            'payment_status' => $transactionStatus,
            'status' => $expectedOrderStatus,
            'midtrans_transaction_id' => 'transaction-123',
            'payment_type' => 'bank_transfer',
        ]);

        if ($expectedOrderStatus === 'dibayar') {
            $this->assertNotNull($order->fresh()->paid_at);
        } else {
            $this->assertNull($order->fresh()->paid_at);
        }
    }

    public static function unpaidTransactionStatuses(): array
    {
        return [
            'pending remains unpaid' => ['pending', null, 'menunggu_pembayaran'],
            'capture challenge remains unpaid' => ['capture', 'challenge', 'menunggu_pembayaran'],
            'capture accepted is paid' => ['capture', 'accept', 'dibayar'],
            'settlement is paid' => ['settlement', null, 'dibayar'],
            'denied remains unpaid' => ['deny', null, 'menunggu_pembayaran'],
            'cancelled remains unpaid' => ['cancel', null, 'menunggu_pembayaran'],
            'expired remains unpaid' => ['expire', null, 'menunggu_pembayaran'],
            'failed remains unpaid' => ['failure', null, 'menunggu_pembayaran'],
        ];
    }

    public function test_duplicate_success_callbacks_do_not_change_stock_or_duplicate_order_notifications(): void
    {
        $customer = $this->customer();
        $product = $this->product(['stok' => 8]);
        $order = $this->order($customer, [
            'total_harga' => '50000.00',
            'midtrans_order_id' => 'BM-DUPLICATE-1',
            'payment_status' => 'pending',
        ]);
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);
        $employee = User::factory()->create(['role' => User::ROLE_KARYAWAN_TOKO]);
        $owner->notify(new PesananBaruNotification($order));
        $employee->notify(new PesananBaruNotification($order));
        $this->assertDatabaseCount('notifications', 2);

        $this->item($order, [
            'produk_id' => $product->id,
            'jumlah' => 2,
            'harga_satuan' => '25000.00',
            'subtotal' => '50000.00',
        ]);
        $service = $this->mock(MidtransService::class);
        $service->shouldReceive('verifyNotificationSignature')
            ->twice()
            ->andReturn(true);
        $service->shouldReceive('transactionStatus')
            ->twice()
            ->andReturn((object) [
                'order_id' => 'BM-DUPLICATE-1',
                'status_code' => '200',
                'gross_amount' => '50000.00',
                'transaction_status' => 'settlement',
                'transaction_id' => 'transaction-duplicate',
            ]);

        $this->post(route('midtrans.notifikasi'), $this->notificationData('BM-DUPLICATE-1'))
            ->assertOk();
        $this->post(route('midtrans.notifikasi'), $this->notificationData('BM-DUPLICATE-1'))
            ->assertOk();

        $this->assertSame(8, $product->fresh()->stok);
        $this->assertSame('dibayar', $order->fresh()->status);
        $this->assertSame(
            0,
            PergerakanStok::where('produk_id', $product->id)->count()
        );
        $this->assertDatabaseCount('transaksi_penjualans', 0);
        $this->assertDatabaseCount('notifications', 2);

        $admin = User::factory()->create(['role' => 'admin']);
        $report = $this->actingAs($admin)->get(route('laporan-penjualan.index'));
        $report->assertOk();
        $this->assertSame(1, (int) $report->viewData('jumlahTransaksi'));
        $this->assertSame(50000.0, (float) $report->viewData('totalOmzet'));
        $this->assertSame(2, (int) $report->viewData('totalKemasan'));

        $this->actingAs($admin)
            ->get(route('transaksi.index'))
            ->assertOk()
            ->assertSee($order->kode_pesanan)
            ->assertViewHas('jumlahTransaksi', 1);

        TransaksiPenjualan::create([
            'kode_transaksi' => 'BR-CASHIER-DASHBOARD',
            'produk_id' => $product->id,
            'nama_pelanggan' => 'Pelanggan Kasir',
            'jumlah' => 1,
            'harga_satuan' => '20000.00',
            'total_harga' => '20000.00',
            'uang_dibayar' => '20000.00',
            'kembalian' => '0.00',
            'metode_pembayaran' => 'Tunai',
            'tanggal_transaksi' => now(),
        ]);

        $employee = User::factory()->create([
            'role' => User::ROLE_KARYAWAN_TOKO,
        ]);
        $this->actingAs($employee)
            ->get(route('karyawan.dashboard'))
            ->assertOk()
            ->assertSee($order->kode_pesanan)
            ->assertViewHas('totalTransaksiHariIni', 2)
            ->assertViewHas('totalPenjualanHariIni', 70000.0)
            ->assertViewHas('jumlahPesananPerluDiproses', 0);

        $employeeTransactions = $this->get(route('karyawan.transaksi.index'))
            ->assertOk()
            ->assertSee($order->kode_pesanan)
            ->assertSee('Dibayar');
        $this->assertSame(2, $employeeTransactions->viewData('jumlahTransaksi'));
        $this->assertSame(70000.0, (float) $employeeTransactions->viewData('totalOmzet'));
        $this->assertSame(
            [$order->id],
            $employeeTransactions->viewData('pesanansPelanggan')->modelKeys()
        );
        $this->assertDatabaseCount('transaksi_penjualans', 1);
    }

    public function test_invalid_signature_does_not_request_status_or_update_order(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, [
            'total_harga' => '50000.00',
            'midtrans_order_id' => 'BM-FORGED-1',
            'payment_status' => 'pending',
        ]);
        $service = $this->mock(MidtransService::class);
        $service->shouldReceive('verifyNotificationSignature')
            ->once()
            ->andReturn(false);
        $service->shouldNotReceive('transactionStatus');

        $this->post(route('midtrans.notifikasi'), $this->notificationData('BM-FORGED-1'))
            ->assertForbidden();

        $this->assertSame('menunggu_pembayaran', $order->fresh()->status);
        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_notification_rejects_amount_that_differs_from_midtrans(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, [
            'total_harga' => '50000.00',
            'midtrans_order_id' => 'BM-MISMATCH-1',
            'payment_status' => 'pending',
        ]);
        $service = $this->mock(MidtransService::class);
        $service->shouldReceive('verifyNotificationSignature')
            ->once()
            ->andReturn(true);
        $service->shouldReceive('transactionStatus')
            ->once()
            ->andReturn((object) [
                'order_id' => 'BM-MISMATCH-1',
                'status_code' => '200',
                'gross_amount' => '49999.00',
                'transaction_status' => 'settlement',
            ]);

        $this->post(route('midtrans.notifikasi'), $this->notificationData('BM-MISMATCH-1'))
            ->assertStatus(422)
            ->assertExactJson(['message' => 'Data transaksi tidak cocok.']);

        $this->assertSame('menunggu_pembayaran', $order->fresh()->status);
        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_server_status_is_authoritative_when_webhook_status_code_is_stale(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, [
            'total_harga' => '50000.00',
            'midtrans_order_id' => 'BM-STALE-1',
            'payment_status' => 'pending',
        ]);
        $service = $this->mock(MidtransService::class);
        $service->shouldReceive('verifyNotificationSignature')
            ->once()
            ->with('BM-STALE-1', '201', '50000.00', str_repeat('a', 128))
            ->andReturn(true);
        $service->shouldReceive('transactionStatus')
            ->once()
            ->andReturn((object) [
                'order_id' => 'BM-STALE-1',
                'status_code' => '200',
                'gross_amount' => '50000.00',
                'transaction_status' => 'settlement',
            ]);

        $this->post(
            route('midtrans.notifikasi'),
            $this->notificationData('BM-STALE-1', '201')
        )->assertOk();

        $this->assertSame('dibayar', $order->fresh()->status);
        $this->assertSame('settlement', $order->fresh()->payment_status);

        $this->actingAs($customer)
            ->get(route('pesanan.index'))
            ->assertOk()
            ->assertSee('Dibayar');
    }

    public function test_verified_settlement_does_not_reactivate_a_cancelled_order(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, [
            'total_harga' => '50000.00',
            'status' => 'dibatalkan',
            'midtrans_order_id' => 'BM-CANCELLED-1',
            'payment_status' => 'pending',
        ]);
        $service = $this->mock(MidtransService::class);
        $service->shouldReceive('verifyNotificationSignature')
            ->once()
            ->andReturn(true);
        $service->shouldReceive('transactionStatus')
            ->once()
            ->andReturn((object) [
                'order_id' => 'BM-CANCELLED-1',
                'status_code' => '200',
                'gross_amount' => '50000.00',
                'transaction_status' => 'settlement',
                'transaction_id' => 'transaction-cancelled',
            ]);

        $this->post(route('midtrans.notifikasi'), $this->notificationData('BM-CANCELLED-1'))
            ->assertOk();

        $this->assertSame('dibatalkan', $order->fresh()->status);
        $this->assertSame('settlement', $order->fresh()->payment_status);
        $this->assertNull($order->fresh()->paid_at);
    }

    public function test_verified_refund_updates_payment_state_and_customer_message(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, [
            'total_harga' => '50000.00',
            'status' => 'dibayar',
            'payment_status' => 'settlement',
            'midtrans_order_id' => 'BM-REFUND-1',
            'paid_at' => now(),
        ]);
        $service = $this->mock(MidtransService::class);
        $service->shouldReceive('verifyNotificationSignature')
            ->once()
            ->andReturn(true);
        $service->shouldReceive('transactionStatus')
            ->once()
            ->andReturn((object) [
                'order_id' => 'BM-REFUND-1',
                'status_code' => '200',
                'gross_amount' => '50000.00',
                'transaction_status' => 'refund',
                'transaction_id' => 'transaction-refund',
            ]);

        $this->post(route('midtrans.notifikasi'), $this->notificationData('BM-REFUND-1'))
            ->assertOk();

        $this->assertSame('dibayar', $order->fresh()->status);
        $this->assertSame('refund', $order->fresh()->payment_status);

        $this->actingAs($customer)
            ->get(route('pesanan.show', $order))
            ->assertOk()
            ->assertSee('Pembayaran telah dikembalikan')
            ->assertSee('Midtrans telah mengonfirmasi pengembalian dana untuk transaksi ini.');
    }

    private function customer(): User
    {
        return User::factory()->create(['role' => 'pelanggan']);
    }

    private function order(User $customer, array $attributes = []): Pesanan
    {
        return Pesanan::create(array_merge([
            'user_id' => $customer->id,
            'kode_pesanan' => 'ORD-'.Str::upper(Str::random(10)),
            'checkout_key' => (string) Str::uuid(),
            'total_harga' => '50000.00',
            'status' => 'menunggu_pembayaran',
        ], $attributes));
    }

    private function item(Pesanan $order, array $attributes = []): PesananItem
    {
        return PesananItem::create(array_merge([
            'pesanan_id' => $order->id,
            'produk_id' => null,
            'nama_produk' => 'Beras Test',
            'berat_kg' => 5,
            'jumlah' => 1,
            'harga_satuan' => '50000.00',
            'subtotal' => '50000.00',
        ], $attributes));
    }

    private function product(array $attributes = []): Produk
    {
        return Produk::create(array_merge([
            'nama_produk' => 'Beras Test',
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'berat_kg' => 5,
            'harga' => '25000.00',
            'stok' => 10,
        ], $attributes));
    }

    private function notificationData(
        string $orderId,
        string $statusCode = '200'
    ): array {
        return [
            'order_id' => $orderId,
            'status_code' => $statusCode,
            'gross_amount' => '50000.00',
            'signature_key' => str_repeat('a', 128),
        ];
    }
}
