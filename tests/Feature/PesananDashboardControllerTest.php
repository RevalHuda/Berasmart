<?php

namespace Tests\Feature;

use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PesananDashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_dashboard_summarizes_all_customer_order_statuses_and_links_recent_orders(): void
    {
        $owner = $this->owner();
        $customer = $this->customer();
        $pendingOrder = $this->order($customer, [
            'kode_pesanan' => 'ORD-OWNER-PENDING',
            'status' => 'menunggu_pembayaran',
        ]);
        $paidOrder = $this->order($customer, [
            'kode_pesanan' => 'ORD-OWNER-PAID',
            'status' => 'dibayar',
        ]);
        $cancelledOrder = $this->order($customer, [
            'kode_pesanan' => 'ORD-OWNER-CANCELLED',
            'status' => 'dibatalkan',
        ]);

        $response = $this->actingAs($owner)
            ->get(route('owner.dashboard'))
            ->assertOk()
            ->assertSee($pendingOrder->kode_pesanan)
            ->assertSee($paidOrder->kode_pesanan)
            ->assertSee($cancelledOrder->kode_pesanan)
            ->assertSee(route('owner.pesanan.index'), false)
            ->assertSee(route('owner.pesanan.show', $pendingOrder), false);

        $this->assertSame(3, $response->viewData('totalPesananPelanggan'));
        $this->assertSame(1, $response->viewData('pesananStatusCounts')->get('menunggu_pembayaran'));
        $this->assertSame(1, $response->viewData('pesananStatusCounts')->get('dibayar'));
        $this->assertSame(1, $response->viewData('pesananStatusCounts')->get('dibatalkan'));
    }

    public function test_employee_dashboard_shows_operational_order_counts_and_detail_links(): void
    {
        $employee = $this->employee();
        $customer = $this->customer();
        $pendingOrder = $this->order($customer, [
            'kode_pesanan' => 'ORD-EMPLOYEE-PENDING',
            'status' => 'menunggu_pembayaran',
        ]);
        $this->order($customer, [
            'kode_pesanan' => 'ORD-EMPLOYEE-PAID',
            'status' => 'dibayar',
        ]);

        $response = $this->actingAs($employee)
            ->get(route('karyawan.dashboard'))
            ->assertOk()
            ->assertSee($pendingOrder->kode_pesanan)
            ->assertSee(route('karyawan.pesanan.index'), false)
            ->assertSee(route('karyawan.pesanan.show', $pendingOrder), false);

        $this->assertSame(1, $response->viewData('jumlahPesananPerluDiproses'));
        $this->assertSame(2, $response->viewData('pesananStatusCounts')->sum());
    }

    public function test_owner_can_list_all_customer_orders_with_search_status_filters_and_pagination(): void
    {
        $owner = $this->owner();
        $customer = $this->customer(['name' => 'Nama Pelanggan Dicari']);
        $matchingOrder = $this->order($customer, [
            'kode_pesanan' => 'ORD-SEARCH-MATCH',
            'status' => 'menunggu_pembayaran',
            'payment_status' => 'pending',
        ]);
        $this->order($this->customer(), [
            'kode_pesanan' => 'ORD-SEARCH-PAID',
            'status' => 'dibayar',
            'payment_status' => 'settlement',
        ]);
        $this->order($this->customer(), [
            'kode_pesanan' => 'ORD-SEARCH-CANCELLED',
            'status' => 'dibatalkan',
        ]);

        $response = $this->actingAs($owner)
            ->get(route('owner.pesanan.index', [
                'q' => 'Nama Pelanggan Dicari',
                'status' => 'menunggu_pembayaran',
                'payment_status' => 'pending',
            ]))
            ->assertOk()
            ->assertSee($matchingOrder->kode_pesanan)
            ->assertDontSee('ORD-SEARCH-PAID')
            ->assertDontSee('ORD-SEARCH-CANCELLED')
            ->assertSee('Nama Pelanggan Dicari')
            ->assertSee(route('owner.pesanan.show', $matchingOrder), false);

        $this->assertSame(1, $response->viewData('pesanans')->total());
    }

    public function test_owner_order_list_paginates_all_customer_orders(): void
    {
        $owner = $this->owner();
        $customer = $this->customer();

        foreach (range(1, 16) as $number) {
            $this->order($customer, [
                'kode_pesanan' => 'ORD-PAGINATED-'.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
            ]);
        }

        $response = $this->actingAs($owner)
            ->get(route('owner.pesanan.index'))
            ->assertOk();

        $this->assertSame(16, $response->viewData('pesanans')->total());
        $this->assertSame(15, $response->viewData('pesanans')->count());
        $this->assertSame(2, $response->viewData('pesanans')->lastPage());
    }

    public function test_owner_order_search_matches_order_code(): void
    {
        $owner = $this->owner();
        $match = $this->order($this->customer(), ['kode_pesanan' => 'ORD-CODE-SEARCH']);
        $this->order($this->customer(), ['kode_pesanan' => 'ORD-NOT-MATCHED']);

        $response = $this->actingAs($owner)
            ->get(route('owner.pesanan.index', ['q' => 'CODE-SEARCH']))
            ->assertOk()
            ->assertSee($match->kode_pesanan)
            ->assertDontSee('ORD-NOT-MATCHED');

        $this->assertSame(1, $response->viewData('pesanans')->total());
    }

    public function test_employee_can_browse_and_filter_customer_orders(): void
    {
        $employee = $this->employee();
        $customer = $this->customer();
        $order = $this->order($customer, [
            'kode_pesanan' => 'ORD-EMPLOYEE-LIST',
            'status' => 'dibayar',
            'payment_status' => 'settlement',
        ]);

        $this->actingAs($employee)
            ->get(route('karyawan.pesanan.index', ['status' => 'dibayar']))
            ->assertOk()
            ->assertSee($order->kode_pesanan)
            ->assertSee($customer->name)
            ->assertSee('Settlement')
            ->assertSee(route('karyawan.pesanan.show', $order), false);
    }

    public function test_owner_order_detail_displays_customer_items_weight_location_status_and_payment_metadata(): void
    {
        $owner = $this->owner();
        $customer = $this->customer(['name' => 'Pelanggan Detail', 'email' => 'detail@example.test']);
        $product = $this->product();
        $order = $this->order($customer, [
            'kode_pesanan' => 'ORD-DETAIL-OWNER',
            'total_harga' => '125000.00',
            'status' => 'dibayar',
            'payment_status' => 'settlement',
            'payment_type' => 'bank_transfer',
            'midtrans_order_id' => 'BM-ORDER-123',
            'midtrans_transaction_id' => 'TXN-123',
            'paid_at' => now(),
            'alamat_pengiriman' => 'Jalan Mawar, nomor 4',
            'latitude_pengiriman' => '-7.7680901',
            'longitude_pengiriman' => '110.2918501',
            'jarak_pengiriman_meter' => '18057.40',
            'payment_url' => 'https://payment.example.test/private-link',
        ]);
        $this->item($order, $product, [
            'nama_produk' => 'Beras Snapshot 5 kg',
            'berat_kg' => 5,
            'jumlah' => 2,
            'harga_satuan' => '50000.00',
            'subtotal' => '100000.00',
        ]);
        $this->item($order, $product, [
            'nama_produk' => 'Beras Snapshot 3 kg',
            'berat_kg' => 3,
            'jumlah' => 1,
            'harga_satuan' => '25000.00',
            'subtotal' => '25000.00',
        ]);

        $this->actingAs($owner)
            ->get(route('owner.pesanan.show', $order))
            ->assertOk()
            ->assertSee($order->kode_pesanan)
            ->assertSee('Pelanggan Detail')
            ->assertSee('detail@example.test')
            ->assertSee('Beras Snapshot 5 kg')
            ->assertSee('5 kg')
            ->assertSee('2 kemasan')
            ->assertSee('Rp 50.000')
            ->assertSee('Rp 100.000')
            ->assertSee('Beras Snapshot 3 kg')
            ->assertSee('3 kg')
            ->assertSee('18,06 km')
            ->assertSee('13 kg')
            ->assertSee('3 kemasan')
            ->assertSee('Rp 125.000')
            ->assertSee('Jalan Mawar, nomor 4')
            ->assertSee('-7.7680901, 110.2918501')
            ->assertSee('https://www.openstreetmap.org/?mlat=-7.7680901&amp;mlon=110.2918501#map=16/-7.7680901/110.2918501', false)
            ->assertSee('Dibayar')
            ->assertSee('Settlement')
            ->assertSee('BANK TRANSFER')
            ->assertSee('BM-ORDER-123')
            ->assertSee('TXN-123')
            ->assertDontSee('https://payment.example.test/private-link');
    }

    public function test_employee_can_open_read_only_order_detail(): void
    {
        $employee = $this->employee();
        $customer = $this->customer();
        $product = $this->product();
        $order = $this->order($customer, [
            'kode_pesanan' => 'ORD-DETAIL-EMPLOYEE',
            'alamat_pengiriman' => 'Jalan Kenanga, nomor 2',
            'latitude_pengiriman' => '-7.7000000',
            'longitude_pengiriman' => '110.5000000',
        ]);
        $this->item($order, $product, [
            'berat_kg' => 5,
            'jumlah' => 2,
        ]);

        $this->actingAs($employee)
            ->get(route('karyawan.pesanan.show', $order))
            ->assertOk()
            ->assertSee($order->kode_pesanan)
            ->assertSee($customer->name)
            ->assertSee('10 kg')
            ->assertSee('Jalan Kenanga, nomor 2')
            ->assertDontSee('Batalkan Pesanan');
    }

    public function test_legacy_order_without_delivery_location_remains_accessible_to_staff(): void
    {
        $employee = $this->employee();
        $legacyOrder = $this->order($this->customer(), ['kode_pesanan' => 'ORD-LEGACY']);

        $this->actingAs($employee)
            ->get(route('karyawan.pesanan.show', $legacyOrder))
            ->assertOk()
            ->assertSee('ORD-LEGACY')
            ->assertSee('Informasi lokasi pengiriman tidak tersedia')
            ->assertDontSee('Lihat Lokasi di OpenStreetMap');
    }

    public function test_staff_order_detail_escapes_customer_and_delivery_text(): void
    {
        $owner = $this->owner();
        $customer = $this->customer(['name' => "Pelanggan <script>alert('x')</script>"]);
        $order = $this->order($customer, [
            'alamat_pengiriman' => "Alamat <script>alert('x')</script>",
            'latitude_pengiriman' => '-7.7000000',
            'longitude_pengiriman' => '110.5000000',
        ]);
        $this->item($order, $this->product(), [
            'nama_produk' => "Beras <script>alert('x')</script>",
        ]);

        $this->actingAs($owner)
            ->get(route('owner.pesanan.show', $order))
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee("<script>alert('x')</script>", false);
    }

    public function test_customer_cannot_access_owner_or_employee_order_pages(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer);

        $this->actingAs($customer)
            ->get(route('owner.pesanan.index'))
            ->assertRedirect(route('pelanggan.dashboard'));

        $this->get(route('owner.pesanan.show', $order))
            ->assertRedirect(route('pelanggan.dashboard'));

        $this->get(route('karyawan.pesanan.index'))
            ->assertRedirect(route('pelanggan.dashboard'));

        $this->get(route('karyawan.pesanan.show', $order))
            ->assertRedirect(route('pelanggan.dashboard'));
    }

    public function test_employee_cannot_access_owner_order_pages_and_owner_cannot_access_employee_pages(): void
    {
        $owner = $this->owner();
        $employee = $this->employee();
        $order = $this->order($this->customer());

        $this->actingAs($employee)
            ->get(route('owner.pesanan.index'))
            ->assertRedirect(route('karyawan.dashboard'));

        $this->get(route('owner.pesanan.show', $order))
            ->assertRedirect(route('karyawan.dashboard'));

        $this->actingAs($owner)
            ->get(route('karyawan.pesanan.index'))
            ->assertRedirect(route('owner.dashboard'));

        $this->get(route('karyawan.pesanan.show', $order))
            ->assertRedirect(route('owner.dashboard'));
    }

    public function test_staff_order_pages_require_role_login(): void
    {
        $order = $this->order($this->customer());

        $this->get(route('owner.pesanan.index'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('owner.pesanan.show', $order))
            ->assertRedirect(route('admin.login'));

        $this->get(route('karyawan.pesanan.index'))
            ->assertRedirect(route('karyawan.login'));

        $this->get(route('karyawan.pesanan.show', $order))
            ->assertRedirect(route('karyawan.login'));
    }

    public function test_owner_can_print_only_the_selected_online_order_from_the_order_list(): void
    {
        $owner = $this->owner();
        $customer = $this->customer(['name' => 'Pelanggan Bukti Online']);
        $order = $this->order($customer, [
            'kode_pesanan' => 'ORD-ONLINE-OWNER-001',
            'total_harga' => '125000.00',
            'status' => 'dibayar',
            'payment_status' => 'settlement',
            'payment_type' => 'bank_transfer',
            'alamat_pengiriman' => 'Jalan Mawar nomor 4',
            'jarak_pengiriman_meter' => '18057.40',
        ]);
        $this->item($order, $this->product(), [
            'nama_produk' => 'Beras Pandan Wangi',
            'berat_kg' => 5,
            'jumlah' => 2,
            'harga_satuan' => '50000.00',
            'subtotal' => '100000.00',
        ]);
        $this->item($order, $this->product(), [
            'nama_produk' => 'Beras Rojolele',
            'berat_kg' => 5,
            'jumlah' => 1,
            'harga_satuan' => '25000.00',
            'subtotal' => '25000.00',
        ]);
        $otherOrder = $this->order($this->customer(), [
            'kode_pesanan' => 'ORD-ONLINE-OTHER-002',
        ]);
        $this->item($otherOrder, $this->product(), [
            'nama_produk' => 'Produk Pesanan Lain',
        ]);

        $this->actingAs($owner)
            ->get(route('owner.pesanan.index'))
            ->assertOk()
            ->assertSee(route('owner.pesanan.cetak', $order), false);

        $this->get(route('owner.pesanan.cetak', $order))
            ->assertOk()
            ->assertSee('Grosir Beras Bu Nina')
            ->assertSee('BUKTI PEMBELIAN ONLINE')
            ->assertSee('ORD-ONLINE-OWNER-001')
            ->assertSee('Pelanggan Bukti Online')
            ->assertSee('Jalan Mawar nomor 4')
            ->assertSee('18,06 km')
            ->assertSee('Beras Pandan Wangi')
            ->assertSee('Beras Rojolele')
            ->assertSee('5 kg/kemasan')
            ->assertSee('2 kemasan')
            ->assertSee('Rp 50.000,00')
            ->assertSee('Rp 100.000,00')
            ->assertSee('Rp 125.000,00')
            ->assertSee('BANK TRANSFER')
            ->assertSee('Settlement')
            ->assertSee('Dibayar')
            ->assertSee('onclick="window.print()"', false)
            ->assertDontSee('ORD-ONLINE-OTHER-002')
            ->assertDontSee('Produk Pesanan Lain');
    }

    public function test_employee_can_see_print_action_and_print_online_order(): void
    {
        $employee = $this->employee();
        $order = $this->order($this->customer(), [
            'kode_pesanan' => 'ORD-ONLINE-EMPLOYEE-001',
            'payment_status' => 'pending',
        ]);
        $this->item($order, $this->product(), [
            'nama_produk' => 'Beras Cianjur',
            'berat_kg' => 10,
            'jumlah' => 2,
        ]);

        $this->actingAs($employee)
            ->get(route('karyawan.pesanan.index'))
            ->assertOk()
            ->assertSee(route('karyawan.pesanan.cetak', $order), false);

        $this->get(route('karyawan.pesanan.cetak', $order))
            ->assertOk()
            ->assertSee('ORD-ONLINE-EMPLOYEE-001')
            ->assertSee('Beras Cianjur')
            ->assertSee('10 kg/kemasan')
            ->assertSee('Pending');
    }

    public function test_customer_cannot_open_owner_or_employee_online_receipts(): void
    {
        $customer = $this->customer();
        $order = $this->order($this->customer());

        $this->actingAs($customer)
            ->get(route('owner.pesanan.cetak', $order))
            ->assertRedirect(route('pelanggan.dashboard'));

        $this->get(route('karyawan.pesanan.cetak', $order))
            ->assertRedirect(route('pelanggan.dashboard'));
    }

    public function test_owner_and_employee_cannot_open_each_others_online_receipt_routes(): void
    {
        $owner = $this->owner();
        $employee = $this->employee();
        $order = $this->order($this->customer());

        $this->actingAs($employee)
            ->get(route('owner.pesanan.cetak', $order))
            ->assertRedirect(route('karyawan.dashboard'));

        $this->actingAs($owner)
            ->get(route('karyawan.pesanan.cetak', $order))
            ->assertRedirect(route('owner.dashboard'));
    }

    public function test_guest_cannot_open_owner_or_employee_online_receipts(): void
    {
        $order = $this->order($this->customer());

        $this->get(route('owner.pesanan.cetak', $order))
            ->assertRedirect(route('admin.login'));

        $this->get(route('karyawan.pesanan.cetak', $order))
            ->assertRedirect(route('karyawan.login'));
    }

    private function owner(): User
    {
        return User::factory()->create(['role' => User::ROLE_OWNER]);
    }

    private function employee(): User
    {
        return User::factory()->create(['role' => User::ROLE_KARYAWAN_TOKO]);
    }

    private function customer(array $attributes = []): User
    {
        return User::factory()->create(array_merge(['role' => User::ROLE_PELANGGAN], $attributes));
    }

    private function order(User $customer, array $attributes = []): Pesanan
    {
        return Pesanan::create(array_merge([
            'user_id' => $customer->id,
            'kode_pesanan' => 'ORD-'.Str::upper(Str::random(10)),
            'checkout_key' => (string) Str::uuid(),
            'total_harga' => '0.00',
            'status' => 'menunggu_pembayaran',
        ], $attributes));
    }

    private function item(Pesanan $order, Produk $product, array $attributes = []): PesananItem
    {
        return PesananItem::create(array_merge([
            'pesanan_id' => $order->id,
            'produk_id' => $product->id,
            'nama_produk' => 'Beras Test',
            'berat_kg' => 5,
            'jumlah' => 1,
            'harga_satuan' => '25000.00',
            'subtotal' => '25000.00',
        ], $attributes));
    }

    private function product(): Produk
    {
        return Produk::create([
            'nama_produk' => 'Produk Beras Test',
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'berat_kg' => 5,
            'harga' => '50000.00',
            'stok' => 10,
            'deskripsi' => 'Produk untuk pengujian detail pesanan.',
        ]);
    }
}
