<?php

namespace Tests\Feature;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use App\Notifications\PesananBaruNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class PesananNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_checkout_notifies_each_owner_and_employee_once_after_order_creation(): void
    {
        $customer = $this->customer();
        $owner = $this->owner();
        $legacyOwner = User::factory()->create(['role' => User::ROLE_ADMIN_LEGACY]);
        $employee = $this->employee();
        $product = $this->product(['stok' => 10]);

        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $product), ['jumlah' => 5])
            ->assertRedirect(route('keranjang.index'));
        $this->fakeOsrmDistance();

        $response = $this->post(route('checkout.store'), $this->deliveryData());
        $order = Pesanan::query()->where('user_id', $customer->id)->firstOrFail();

        $response->assertRedirect(route('pesanan.show', $order));
        $this->assertSame(5, $product->fresh()->stok);
        $this->assertDatabaseCount('notifications', 3);

        foreach ([$owner, $legacyOwner, $employee] as $recipient) {
            $notification = $recipient->notifications()->firstOrFail();

            $this->assertSame(PesananBaruNotification::TYPE, $notification->type);
            $this->assertSame($order->id, $notification->data['order_id']);
            $this->assertSame($order->kode_pesanan, $notification->data['kode_pesanan']);
            $this->assertSame($customer->name, $notification->data['nama_pelanggan']);
            $this->assertSame('125000.00', $notification->data['total_harga']);
            $this->assertNull($notification->data['payment_status']);
            $this->assertNull($notification->read_at);
        }

        $this->post(route('keranjang.items.store', $product), ['jumlah' => 5])
            ->assertRedirect(route('keranjang.index'));
        $this->withSession([
            'cart' => [
                'user_id' => $customer->id,
                'checkout_key' => $order->checkout_key,
                'items' => [(string) $product->id => 5],
            ],
        ]);
        $this->post(route('checkout.store'), $this->deliveryData())
            ->assertRedirect(route('pesanan.show', $order));

        $this->assertDatabaseCount('notifications', 3);
        $this->assertSame(5, $product->fresh()->stok);
    }

    public function test_notification_storage_failure_does_not_fail_checkout(): void
    {
        $customer = $this->customer();
        $this->owner();
        $product = $this->product(['stok' => 10]);
        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $product), ['jumlah' => 5]);
        $this->fakeOsrmDistance();
        DatabaseNotification::creating(
            fn (): never => throw new \RuntimeException('Simulated notification storage failure.')
        );
        Log::spy();

        $response = $this->post(route('checkout.store'), $this->deliveryData());

        $order = Pesanan::query()->where('user_id', $customer->id)->firstOrFail();
        $response->assertRedirect(route('pesanan.show', $order));
        $this->assertSame(5, $product->fresh()->stok);
        $this->assertDatabaseCount('notifications', 0);
        Log::shouldHaveReceived('error')->once();
    }

    public function test_dashboard_shows_correct_unread_count_and_notifications_persist_after_logout(): void
    {
        $owner = $this->owner();
        $customer = $this->customer();
        $readOrder = $this->order($customer, ['kode_pesanan' => 'ORD-READ-01']);
        $unreadOrder = $this->order($customer, ['kode_pesanan' => 'ORD-UNREAD-01']);

        $owner->notify(new PesananBaruNotification($readOrder));
        $owner->notify(new PesananBaruNotification($unreadOrder));
        $owner->notifications()->where('data->order_id', $readOrder->id)->firstOrFail()->markAsRead();

        $this->actingAs($owner)
            ->post(route('admin.logout'));
        $this->assertGuest();

        $this->actingAs($owner)
            ->get(route('owner.dashboard'))
            ->assertOk()
            ->assertSee('Notifikasi, 1 belum dibaca', false)
            ->assertSee($unreadOrder->kode_pesanan)
            ->assertSee(route('owner.notifikasi.index'), false);

        $this->assertDatabaseCount('notifications', 2);
    }

    public function test_employee_dashboard_shows_unread_notification_count_and_latest_order(): void
    {
        $employee = $this->employee();
        $order = $this->order($this->customer(), ['kode_pesanan' => 'ORD-EMPLOYEE-BELL']);
        $employee->notify(new PesananBaruNotification($order));

        $this->actingAs($employee)
            ->get(route('karyawan.dashboard'))
            ->assertOk()
            ->assertSee('Notifikasi, 1 belum dibaca', false)
            ->assertSee($order->kode_pesanan)
            ->assertSee(route('karyawan.notifikasi.index'), false);
    }

    public function test_owner_can_open_and_mark_notifications_read(): void
    {
        $owner = $this->owner();
        $employee = $this->employee();
        $customer = $this->customer();
        $openedOrder = $this->order($customer, ['kode_pesanan' => 'ORD-OPEN-01']);
        $readOrder = $this->order($customer, ['kode_pesanan' => 'ORD-MARK-01']);
        $readAllOrder = $this->order($customer, ['kode_pesanan' => 'ORD-MARK-ALL']);

        $owner->notify(new PesananBaruNotification($openedOrder));
        $owner->notify(new PesananBaruNotification($readOrder));
        $owner->notify(new PesananBaruNotification($readAllOrder));
        $employee->notify(new PesananBaruNotification($openedOrder));
        $employee->notify(new PesananBaruNotification($readOrder));
        $employee->notify(new PesananBaruNotification($readAllOrder));
        $openedNotification = $owner->notifications()
            ->where('data->order_id', $openedOrder->id)
            ->firstOrFail();
        $readNotification = $owner->notifications()
            ->where('data->order_id', $readOrder->id)
            ->firstOrFail();
        $employeeOpenedNotification = $employee->notifications()
            ->where('data->order_id', $openedOrder->id)
            ->firstOrFail();
        $employeeReadNotification = $employee->notifications()
            ->where('data->order_id', $readOrder->id)
            ->firstOrFail();
        $employeeReadAllNotification = $employee->notifications()
            ->where('data->order_id', $readAllOrder->id)
            ->firstOrFail();

        $this->actingAs($owner)
            ->get(route('owner.notifikasi.index'))
            ->assertOk()
            ->assertSee($openedOrder->kode_pesanan)
            ->assertSee($openedOrder->pelanggan->name)
            ->assertSee('125.000')
            ->assertSee($openedOrder->created_at->format('d/m/Y H:i'));

        $this->get(route('owner.notifikasi.open', $openedNotification->id))
            ->assertRedirect(route('owner.pesanan.show', $openedOrder));
        $this->assertNotNull($openedNotification->fresh()->read_at);
        $this->assertNotNull($employeeOpenedNotification->fresh()->read_at);

        $this->post(route('owner.notifikasi.read', $readNotification->id))
            ->assertRedirect(route('owner.notifikasi.index'));
        $this->assertNotNull($readNotification->fresh()->read_at);
        $this->assertNotNull($employeeReadNotification->fresh()->read_at);

        $this->post(route('owner.notifikasi.read-all'))
            ->assertRedirect(route('owner.notifikasi.index'));
        $this->assertSame(0, $owner->unreadNotifications()->count());
        $this->assertNotNull($employeeReadAllNotification->fresh()->read_at);
        $this->assertSame(0, $employee->unreadNotifications()->count());
    }

    public function test_employee_read_syncs_only_the_same_order_and_refreshes_owner_and_employee_badges(): void
    {
        $owner = $this->owner();
        $employee = $this->employee();
        $customer = $this->customer();
        $sharedOrder = $this->order($customer, ['kode_pesanan' => 'ORD-SYNC-ONE']);
        $otherOrder = $this->order($customer, ['kode_pesanan' => 'ORD-SYNC-TWO']);

        $owner->notify(new PesananBaruNotification($sharedOrder));
        $owner->notify(new PesananBaruNotification($otherOrder));
        $employee->notify(new PesananBaruNotification($sharedOrder));
        $employee->notify(new PesananBaruNotification($otherOrder));
        $employeeNotification = $employee->notifications()
            ->where('data->order_id', $sharedOrder->id)
            ->firstOrFail();
        $ownerSharedNotification = $owner->notifications()
            ->where('data->order_id', $sharedOrder->id)
            ->firstOrFail();
        $ownerOtherNotification = $owner->notifications()
            ->where('data->order_id', $otherOrder->id)
            ->firstOrFail();
        $employeeOtherNotification = $employee->notifications()
            ->where('data->order_id', $otherOrder->id)
            ->firstOrFail();

        $this->actingAs($employee)
            ->post(route('karyawan.notifikasi.read', $employeeNotification->id))
            ->assertRedirect(route('karyawan.notifikasi.index'));

        $this->assertNotNull($ownerSharedNotification->fresh()->read_at);
        $this->assertNotNull($employeeNotification->fresh()->read_at);
        $this->assertNull($ownerOtherNotification->fresh()->read_at);
        $this->assertNull($employeeOtherNotification->fresh()->read_at);

        $this->actingAs($owner)
            ->get(route('owner.dashboard'))
            ->assertOk()
            ->assertSee('Notifikasi, 1 belum dibaca', false);

        $this->actingAs($employee)
            ->get(route('karyawan.dashboard'))
            ->assertOk()
            ->assertSee('Notifikasi, 1 belum dibaca', false);
    }

    public function test_mark_all_syncs_order_notifications_for_all_internal_users_only(): void
    {
        $owner = $this->owner();
        $secondOwner = $this->owner();
        $employee = $this->employee();
        $secondEmployee = $this->employee();
        $order = $this->order($this->customer(), ['kode_pesanan' => 'ORD-SYNC-ALL']);
        $otherOrder = $this->order($this->customer(), ['kode_pesanan' => 'ORD-SYNC-ALL-OTHER']);
        $recipients = [$owner, $secondOwner, $employee, $secondEmployee];

        foreach ($recipients as $recipient) {
            $recipient->notify(new PesananBaruNotification($order));
            $recipient->notify(new PesananBaruNotification($otherOrder));
        }

        $unrelatedNotification = DatabaseNotification::create([
            'id' => (string) Str::uuid(),
            'type' => 'App\\Notifications\\UnrelatedNotification',
            'notifiable_type' => (new User)->getMorphClass(),
            'notifiable_id' => $owner->id,
            'data' => ['order_id' => $order->id],
        ]);

        $this->actingAs($employee)
            ->post(route('karyawan.notifikasi.read-all'))
            ->assertRedirect(route('karyawan.notifikasi.index'));

        foreach ($recipients as $recipient) {
            $this->assertSame(0, $recipient->unreadNotifications()
                ->where('type', PesananBaruNotification::TYPE)
                ->count());
        }

        $this->assertNull($unrelatedNotification->fresh()->read_at);
        $this->assertDatabaseCount('notifications', 9);
    }

    public function test_employee_can_open_order_notification_using_employee_detail_route(): void
    {
        $employee = $this->employee();
        $order = $this->order($this->customer());
        $employee->notify(new PesananBaruNotification($order));
        $notification = $employee->notifications()->firstOrFail();

        $this->actingAs($employee)
            ->get(route('karyawan.notifikasi.index'))
            ->assertOk()
            ->assertSee($order->kode_pesanan);

        $this->get(route('karyawan.notifikasi.open', $notification->id))
            ->assertRedirect(route('karyawan.pesanan.show', $order));
    }

    public function test_customers_and_other_internal_roles_cannot_access_notification_pages(): void
    {
        $customer = $this->customer();
        $owner = $this->owner();
        $employee = $this->employee();

        $this->actingAs($customer)
            ->get(route('owner.notifikasi.index'))
            ->assertRedirect(route('pelanggan.dashboard'));
        $this->get(route('karyawan.notifikasi.index'))
            ->assertRedirect(route('pelanggan.dashboard'));

        $this->actingAs($employee)
            ->get(route('owner.notifikasi.index'))
            ->assertRedirect(route('karyawan.dashboard'));

        $this->actingAs($owner)
            ->get(route('karyawan.notifikasi.index'))
            ->assertRedirect(route('owner.dashboard'));
    }

    public function test_owner_whatsapp_link_normalizes_number_and_contains_order_details(): void
    {
        config(['services.whatsapp.owner_number' => '+62 812-3456-7890']);
        $order = $this->order($this->customer(['name' => 'Dewi Pembeli']), [
            'kode_pesanan' => 'ORD-WA-OWNER',
            'total_harga' => '125000.00',
            'payment_status' => 'pending',
        ]);

        $response = $this->actingAs($this->owner())
            ->get(route('owner.pesanan.show', $order))
            ->assertOk()
            ->assertSee('Kirim WhatsApp (Owner)')
            ->assertSee('https://wa.me/6281234567890', false);

        $this->assertSame(
            implode("\n", [
                'Pesanan baru BerasMart',
                'Kode pesanan: ORD-WA-OWNER',
                'Nama pelanggan: Dewi Pembeli',
                'Total belanja: Rp 125.000',
                'Status pembayaran: Pending',
                'Tanggal pesanan: '.$order->created_at->format('d/m/Y H:i'),
                'Detail pesanan: '.route('owner.pesanan.show', $order),
            ]),
            $this->whatsappMessage($response, '6281234567890'),
        );
    }

    public function test_employee_whatsapp_links_normalize_each_configured_number(): void
    {
        config([
            'services.whatsapp.karyawan_numbers' => '0812-3456-7890, +62 813 4567 8901',
        ]);
        $order = $this->order($this->customer(), ['kode_pesanan' => 'ORD-WA-STAFF']);

        $response = $this->actingAs($this->employee())
            ->get(route('karyawan.pesanan.show', $order))
            ->assertOk()
            ->assertSee('Kirim WhatsApp (Karyawan 1)')
            ->assertSee('https://wa.me/6281234567890', false)
            ->assertSee('https://wa.me/6281345678901', false);

        $this->assertStringContainsString(
            'Detail pesanan: '.route('karyawan.pesanan.show', $order),
            $this->whatsappMessage($response, '6281345678901'),
        );
    }

    public function test_missing_whatsapp_number_shows_configuration_message_without_invalid_link(): void
    {
        config(['services.whatsapp.owner_number' => '']);
        $order = $this->order($this->customer());

        $this->actingAs($this->owner())
            ->get(route('owner.pesanan.show', $order))
            ->assertOk()
            ->assertSee('Nomor WhatsApp belum diatur pada konfigurasi aplikasi.')
            ->assertSee('WHATSAPP_OWNER_NUMBER')
            ->assertDontSee('https://wa.me/', false);
    }

    private function customer(array $attributes = []): User
    {
        return User::factory()->create([
            'role' => User::ROLE_PELANGGAN,
            ...$attributes,
        ]);
    }

    private function owner(): User
    {
        return User::factory()->create(['role' => User::ROLE_OWNER]);
    }

    private function employee(): User
    {
        return User::factory()->create(['role' => User::ROLE_KARYAWAN_TOKO]);
    }

    private function product(array $attributes = []): Produk
    {
        return Produk::create([
            'nama_produk' => 'Beras Notifikasi',
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'berat_kg' => 5,
            'harga' => '25000.00',
            'stok' => 10,
            ...$attributes,
        ]);
    }

    private function order(User $customer, array $attributes = []): Pesanan
    {
        return Pesanan::create([
            'user_id' => $customer->id,
            'kode_pesanan' => 'ORD-'.Str::upper(Str::random(10)),
            'checkout_key' => (string) Str::uuid(),
            'total_harga' => '125000.00',
            'status' => 'menunggu_pembayaran',
            ...$attributes,
        ]);
    }

    private function fakeOsrmDistance(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'router.project-osrm.org/route/v1/driving/*' => Http::response([
                'code' => 'Ok',
                'routes' => [['distance' => 10_000]],
            ]),
        ]);
    }

    private function deliveryData(): array
    {
        return [
            'alamat_pengiriman' => 'Jalan Melati, nomor 8',
            'latitude_pengiriman' => '-7.7000000',
            'longitude_pengiriman' => '110.5000000',
        ];
    }

    private function whatsappMessage(TestResponse $response, string $number): string
    {
        $pattern = '/href="(https:\/\/wa\.me\/'.preg_quote($number, '/').'\?text=[^"]+)"/';
        $matches = [];
        $matchCount = preg_match($pattern, $response->getContent(), $matches);

        $this->assertSame(1, $matchCount);

        parse_str((string) parse_url(html_entity_decode($matches[1]), PHP_URL_QUERY), $query);

        return $query['text'];
    }
}
