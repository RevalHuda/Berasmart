<?php

namespace Tests\Feature;

use App\Models\PergerakanStok;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\TransaksiPenjualan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RoleAndAuthKaryawanTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_login_redirects_to_owner_dashboard(): void
    {
        $owner = User::factory()->create([
            'email' => 'owner-login@example.com',
            'password' => 'password123',
            'role' => User::ROLE_OWNER,
        ]);

        $this->post(route('admin.login.process'), [
            'email' => $owner->email,
            'password' => 'password123',
        ])->assertRedirect(route('owner.dashboard'));

        $this->assertAuthenticatedAs($owner);
    }

    public function test_store_employee_login_redirects_to_store_dashboard(): void
    {
        $employee = User::factory()->create([
            'email' => 'karyawan-login@example.com',
            'password' => 'password123',
            'role' => User::ROLE_KARYAWAN_TOKO,
        ]);

        $this->post(route('karyawan.login.process'), [
            'email' => $employee->email,
            'password' => 'password123',
        ])->assertRedirect(route('karyawan.dashboard'));

        $this->assertAuthenticatedAs($employee);
    }

    public function test_customer_login_redirects_to_customer_dashboard(): void
    {
        $customer = User::factory()->create([
            'email' => 'customer-login@example.com',
            'password' => 'password123',
            'role' => User::ROLE_PELANGGAN,
        ]);

        $this->post(route('pelanggan.login.process'), [
            'email' => $customer->email,
            'password' => 'password123',
        ])->assertRedirect(route('pelanggan.dashboard'));

        $this->assertAuthenticatedAs($customer);
    }

    public function test_role_specific_redirects_are_respected_after_login(): void
    {
        $owner = User::factory()->create([
            'email' => 'owner-redirect@example.com',
            'password' => 'password123',
            'role' => User::ROLE_OWNER,
        ]);
        $employee = User::factory()->create([
            'email' => 'karyawan-redirect@example.com',
            'password' => 'password123',
            'role' => User::ROLE_KARYAWAN_TOKO,
        ]);
        $customer = User::factory()->create([
            'email' => 'customer-redirect@example.com',
            'password' => 'password123',
            'role' => User::ROLE_PELANGGAN,
        ]);

        $this->actingAs($owner)
            ->get(route('admin.login'))
            ->assertRedirect(route('owner.dashboard'));

        $this->actingAs($employee)
            ->get(route('karyawan.login'))
            ->assertRedirect(route('karyawan.dashboard'));

        $this->actingAs($customer)
            ->get(route('pelanggan.login'))
            ->assertRedirect(route('pelanggan.dashboard'));
    }

    public function test_store_employee_cannot_access_owner_dashboard(): void
    {
        $employee = User::factory()->create([
            'role' => User::ROLE_KARYAWAN_TOKO,
        ]);

        $this->actingAs($employee)
            ->get(route('owner.dashboard'))
            ->assertRedirect(route('karyawan.dashboard'));
    }

    public function test_customer_cannot_access_store_employee_dashboard(): void
    {
        $customer = User::factory()->create([
            'role' => User::ROLE_PELANGGAN,
        ]);

        $this->actingAs($customer)
            ->get(route('karyawan.dashboard'))
            ->assertRedirect(route('pelanggan.dashboard'));
    }

    public function test_guests_cannot_access_protected_dashboards(): void
    {
        $this->get(route('owner.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('karyawan.dashboard'))->assertRedirect(route('karyawan.login'));
        $this->get(route('pelanggan.dashboard'))->assertRedirect(route('pelanggan.login', ['redirect' => route('pelanggan.dashboard')]));
    }

    public function test_owner_can_manage_store_employee_accounts(): void
    {
        $owner = User::factory()->create([
            'role' => User::ROLE_OWNER,
        ]);

        $this->actingAs($owner)
            ->get(route('karyawan.index'))
            ->assertOk();

        $this->actingAs($owner)
            ->post(route('karyawan.store'), [
                'name' => 'Budi Karyawan',
                'email' => 'budi.karyawan@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('karyawan.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'budi.karyawan@example.com',
            'role' => User::ROLE_KARYAWAN_TOKO,
        ]);

        $employee = User::query()->where('email', 'budi.karyawan@example.com')->firstOrFail();

        $this->actingAs($owner)
            ->get(route('karyawan.edit', $employee))
            ->assertOk();

        $this->actingAs($owner)
            ->put(route('karyawan.update', $employee), [
                'name' => 'Budi Karyawan Baru',
                'email' => 'budi.baru@example.com',
                'password' => 'newpassword',
                'password_confirmation' => 'newpassword',
            ])
            ->assertRedirect(route('karyawan.index'));

        $employee->refresh();
        $this->assertSame('Budi Karyawan Baru', $employee->name);
        $this->assertSame('budi.baru@example.com', $employee->email);

        $this->actingAs($owner)
            ->delete(route('karyawan.destroy', $employee))
            ->assertRedirect(route('karyawan.index'));

        $this->assertDatabaseMissing('users', [
            'email' => 'budi.baru@example.com',
        ]);
    }

    public function test_store_employee_dashboard_uses_real_operational_data(): void
    {
        $employee = User::factory()->create([
            'role' => User::ROLE_KARYAWAN_TOKO,
        ]);

        $produk = Produk::create([
            'nama_produk' => 'Beras Premium',
            'jenis_beras' => 'Premium',
            'kualitas' => 'A',
            'berat_kg' => 5,
            'harga' => 150000,
            'stok' => 10,
            'deskripsi' => 'Beras premium',
        ]);

        TransaksiPenjualan::create([
            'kode_transaksi' => 'BR-TEST-001',
            'produk_id' => $produk->id,
            'nama_pelanggan' => 'Test Pembeli',
            'jumlah' => 2,
            'harga_satuan' => 150000,
            'total_harga' => 300000,
            'uang_dibayar' => 300000,
            'kembalian' => 0,
            'metode_pembayaran' => 'Tunai',
            'tanggal_transaksi' => now(),
        ]);

        Pesanan::create([
            'user_id' => $employee->id,
            'kode_pesanan' => 'ORD-TEST-001',
            'checkout_key' => 'checkout-001',
            'total_harga' => 150000,
            'status' => 'menunggu_pembayaran',
            'catatan' => 'Menunggu konfirmasi',
        ]);

        $this->actingAs($employee)
            ->get(route('karyawan.dashboard'))
            ->assertOk()
            ->assertSee('1')
            ->assertSee('Rp 300.000')
            ->assertSee('1')
            ->assertSee('Produk Tersedia')
            ->assertSee('Riwayat Transaksi Terbaru');
    }

    public function test_customer_checkout_is_visible_to_store_employee_without_becoming_a_cashier_transaction(): void
    {
        $customer = User::factory()->create([
            'name' => 'Pelanggan Online',
            'role' => User::ROLE_PELANGGAN,
        ]);
        $employee = User::factory()->create([
            'role' => User::ROLE_KARYAWAN_TOKO,
        ]);
        $product = Produk::create([
            'nama_produk' => 'Beras Pesanan Online',
            'jenis_beras' => 'Premium',
            'kualitas' => 'A',
            'berat_kg' => 15,
            'harga' => 25000,
            'stok' => 10,
            'deskripsi' => 'Produk checkout online.',
        ]);

        $this->actingAs($customer)
            ->post(route('keranjang.items.store', $product), ['jumlah' => 2])
            ->assertRedirect(route('keranjang.index'));
        Http::preventStrayRequests();
        Http::fake([
            'router.project-osrm.org/route/v1/driving/*' => Http::response([
                'code' => 'Ok',
                'routes' => [
                    ['distance' => 10_000],
                ],
            ]),
        ]);
        $this->post(route('checkout.store'), [
            'alamat_pengiriman' => 'Jalan Melati, nomor 8',
            'latitude_pengiriman' => '-7.7000000',
            'longitude_pengiriman' => '110.5000000',
        ])->assertRedirect();
        $order = Pesanan::with('items')->where('user_id', $customer->id)->firstOrFail();

        $this->assertSame('menunggu_pembayaran', $order->status);
        $this->assertNull($order->payment_status);
        $this->assertSame(8, $product->fresh()->stok);
        $this->assertSame(0, TransaksiPenjualan::count());
        $this->assertDatabaseHas('pergerakan_stoks', [
            'produk_id' => $product->id,
            'jenis' => PergerakanStok::TYPE_CHECKOUT,
            'jumlah' => 2,
            'stok_sebelum' => 10,
            'stok_sesudah' => 8,
            'referensi_tipe' => 'pesanan_item',
            'referensi_id' => $order->items->first()->id,
        ]);

        $employeeTransactions = $this->actingAs($employee)
            ->get(route('karyawan.transaksi.index'))
            ->assertOk()
            ->assertSee($order->kode_pesanan)
            ->assertSee($customer->name)
            ->assertSee('Beras Pesanan Online')
            ->assertSee('2 kemasan')
            ->assertSee('Menunggu Pembayaran')
            ->assertSee('Belum dimulai');

        $this->assertSame(0, $employeeTransactions->viewData('jumlahTransaksi'));
        $this->assertSame(0.0, (float) $employeeTransactions->viewData('totalOmzet'));
        $this->assertSame(
            [$order->id],
            $employeeTransactions->viewData('pesanansPelanggan')->modelKeys()
        );

        $this->get(route('karyawan.dashboard'))
            ->assertOk()
            ->assertSee($order->kode_pesanan)
            ->assertSee($customer->name)
            ->assertViewHas('jumlahPesananPerluDiproses', 1)
            ->assertViewHas('totalTransaksiHariIni', 0);

        $this->get(route('karyawan.stok.index'))
            ->assertOk()
            ->assertSee('Checkout pelanggan')
            ->assertSee($order->kode_pesanan);
    }

    public function test_store_employee_can_record_stock_in_and_stay_in_employee_area(): void
    {
        $employee = User::factory()->create([
            'role' => User::ROLE_KARYAWAN_TOKO,
        ]);

        $produk = Produk::create([
            'nama_produk' => 'Beras Premium',
            'jenis_beras' => 'Premium',
            'kualitas' => 'A',
            'berat_kg' => 5,
            'harga' => 150000,
            'stok' => 10,
            'deskripsi' => 'Beras premium',
        ]);

        $this->actingAs($employee)
            ->post(route('karyawan.stok-masuk.store'), [
                'produk_id' => $produk->id,
                'nama_supplier' => 'CV Maju Makmur',
                'jumlah' => 8,
                'harga_beli' => 12500,
                'tanggal_masuk' => now()->toDateString(),
                'catatan' => 'Pengiriman pertama bulan ini',
            ])
            ->assertRedirect(route('karyawan.stok-masuk.index'));

        $this->assertDatabaseHas('stok_masuks', [
            'produk_id' => $produk->id,
            'nama_supplier' => 'CV Maju Makmur',
            'jumlah' => 8,
        ]);
        $this->assertSame(18, $produk->fresh()->stok);
        $this->assertDatabaseHas('pergerakan_stoks', [
            'produk_id' => $produk->id,
            'user_id' => $employee->id,
            'jenis' => PergerakanStok::TYPE_STOCK_IN,
            'jumlah' => 8,
            'stok_sebelum' => 10,
            'stok_sesudah' => 18,
        ]);
    }

    public function test_store_employee_dashboard_includes_all_required_operational_links(): void
    {
        $employee = User::factory()->create([
            'role' => User::ROLE_KARYAWAN_TOKO,
        ]);

        $this->actingAs($employee)
            ->get(route('karyawan.dashboard'))
            ->assertOk()
            ->assertSee(route('karyawan.transaksi.index'), false)
            ->assertSee(route('karyawan.produk.index'), false)
            ->assertSee(route('karyawan.stok.index'), false)
            ->assertSee(route('karyawan.stok-masuk.index'), false)
            ->assertSee(route('karyawan.logout'), false)
            ->assertSee('aria-label="Menu karyawan toko"', false)
            ->assertSee('aria-current="page"', false)
            ->assertDontSee(route('owner.dashboard'), false)
            ->assertDontSee(route('karyawan.index'), false);
    }

    public function test_all_store_employee_pages_render_the_shared_layout_and_active_menu(): void
    {
        $employee = User::factory()->create([
            'role' => User::ROLE_KARYAWAN_TOKO,
        ]);
        $produk = Produk::create([
            'nama_produk' => 'Beras Layout Test',
            'jenis_beras' => 'Premium',
            'kualitas' => 'A',
            'berat_kg' => 5,
            'harga' => 150000,
            'stok' => 10,
            'deskripsi' => 'Produk untuk menguji layout Karyawan.',
        ]);

        $pages = [
            ['karyawan.dashboard', [], 'karyawan.dashboard'],
            ['karyawan.transaksi.index', [], 'karyawan.transaksi.index'],
            ['karyawan.transaksi.create', [], 'karyawan.transaksi.index'],
            ['karyawan.produk.index', [], 'karyawan.produk.index'],
            ['karyawan.produk.create', [], 'karyawan.produk.index'],
            ['karyawan.produk.edit', ['produk' => $produk], 'karyawan.produk.index'],
            ['karyawan.stok.index', [], 'karyawan.stok.index'],
            ['karyawan.stok-masuk.index', [], 'karyawan.stok-masuk.index'],
            ['karyawan.stok-masuk.create', [], 'karyawan.stok-masuk.index'],
        ];

        foreach ($pages as [$pageRoute, $parameters, $activeRoute]) {
            $activePath = parse_url(route($activeRoute), PHP_URL_PATH);
            $response = $this->actingAs($employee)->get(route($pageRoute, $parameters));

            $response
                ->assertOk()
                ->assertSee('<aside class="karyawan-sidebar">', false)
                ->assertSee('<header class="karyawan-topbar">', false)
                ->assertSee('action="'.route('karyawan.logout').'"', false);

            preg_match_all(
                '/<a href="([^"]+)"\s+class="active"\s+aria-current="page"/',
                $response->getContent(),
                $activeLinks
            );

            $this->assertSame(1, count($activeLinks[1]));
            $this->assertSame($activePath, parse_url($activeLinks[1][0], PHP_URL_PATH));
        }
    }

    public function test_store_employee_can_create_a_sale_and_reduce_stock_once(): void
    {
        $employee = User::factory()->create([
            'role' => User::ROLE_KARYAWAN_TOKO,
        ]);

        $produk = Produk::create([
            'nama_produk' => 'Beras Premium Karyawan',
            'jenis_beras' => 'Premium',
            'kualitas' => 'A',
            'berat_kg' => 5,
            'harga' => 150000,
            'stok' => 10,
            'deskripsi' => 'Produk untuk uji transaksi karyawan',
        ]);

        $this->actingAs($employee)
            ->from(route('karyawan.transaksi.create'))
            ->post(route('karyawan.transaksi.store'), [
                'produk_id' => $produk->id,
                'nama_pelanggan' => 'Budi Pelanggan',
                'jumlah' => 2,
                'uang_dibayar' => 400000,
                'metode_pembayaran' => 'Tunai',
            ])
            ->assertRedirect(route('karyawan.transaksi.index'));

        $this->assertDatabaseHas('transaksi_penjualans', [
            'produk_id' => $produk->id,
            'jumlah' => 2,
            'nama_pelanggan' => 'Budi Pelanggan',
            'metode_pembayaran' => 'Tunai',
        ]);
        $this->assertSame(8, $produk->fresh()->stok);
        $this->assertSame(1, TransaksiPenjualan::count());
    }

    public function test_store_employee_sale_is_rejected_when_stock_is_insufficient_and_stock_stays_unchanged(): void
    {
        $employee = User::factory()->create([
            'role' => User::ROLE_KARYAWAN_TOKO,
        ]);

        $produk = Produk::create([
            'nama_produk' => 'Beras Cadangan',
            'jenis_beras' => 'Medium',
            'kualitas' => 'B',
            'berat_kg' => 5,
            'harga' => 150000,
            'stok' => 2,
            'deskripsi' => 'Produk gagal transaksi due to stock',
        ]);

        $this->actingAs($employee)
            ->from(route('karyawan.transaksi.create'))
            ->post(route('karyawan.transaksi.store'), [
                'produk_id' => $produk->id,
                'nama_pelanggan' => 'Andi',
                'jumlah' => 3,
                'uang_dibayar' => 500000,
                'metode_pembayaran' => 'Tunai',
            ])
            ->assertSessionHasErrors('jumlah');

        $this->assertSame(2, $produk->fresh()->stok);
        $this->assertDatabaseCount('transaksi_penjualans', 0);
    }

    public function test_store_employee_can_access_employee_operational_pages_but_not_owner_only_pages(): void
    {
        $employee = User::factory()->create([
            'role' => User::ROLE_KARYAWAN_TOKO,
        ]);

        $this->actingAs($employee)
            ->get(route('karyawan.transaksi.index'))
            ->assertOk();

        $this->actingAs($employee)
            ->get(route('karyawan.transaksi.create'))
            ->assertOk();

        $this->actingAs($employee)
            ->get(route('karyawan.produk.index'))
            ->assertOk();

        $this->actingAs($employee)
            ->get(route('karyawan.produk.create'))
            ->assertOk();

        $this->actingAs($employee)
            ->get(route('karyawan.stok.index'))
            ->assertOk();

        $this->actingAs($employee)
            ->get(route('karyawan.stok-masuk.index'))
            ->assertOk();

        $this->actingAs($employee)
            ->get(route('karyawan.stok-masuk.create'))
            ->assertOk();

        $this->actingAs($employee)
            ->get(route('produk.index'))
            ->assertRedirect(route('karyawan.dashboard'));

        $this->actingAs($employee)
            ->get(route('transaksi.index'))
            ->assertRedirect(route('karyawan.dashboard'));

        $this->actingAs($employee)
            ->get(route('pergerakan-stok.index'))
            ->assertRedirect(route('karyawan.dashboard'));

        $this->actingAs($employee)
            ->get(route('karyawan.index'))
            ->assertRedirect(route('karyawan.dashboard'));
    }

    public function test_customer_cannot_access_owner_management_pages(): void
    {
        $customer = User::factory()->create([
            'role' => User::ROLE_PELANGGAN,
        ]);

        $this->actingAs($customer)
            ->get(route('karyawan.index'))
            ->assertRedirect(route('pelanggan.dashboard'));

        $this->actingAs($customer)
            ->get(route('karyawan.create'))
            ->assertRedirect(route('pelanggan.dashboard'));
    }
}
