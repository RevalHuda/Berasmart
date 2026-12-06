<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_routes_are_registered(): void
    {
        $this->assertTrue(Route::has('beranda'));
        $this->assertTrue(Route::has('admin.login'));
        $this->assertTrue(Route::has('admin.login.process'));
        $this->assertTrue(Route::has('admin.dashboard'));
        $this->assertTrue(Route::has('owner.dashboard'));
        $this->assertTrue(Route::has('admin.logout'));
        $this->assertTrue(Route::has('karyawan.index'));
        $this->assertTrue(Route::has('karyawan.create'));
        $this->assertTrue(Route::has('karyawan.store'));
        $this->assertTrue(Route::has('karyawan.edit'));
        $this->assertTrue(Route::has('karyawan.update'));
        $this->assertTrue(Route::has('karyawan.destroy'));
        $this->assertTrue(Route::has('karyawan.login'));
        $this->assertTrue(Route::has('karyawan.login.process'));
        $this->assertTrue(Route::has('karyawan.dashboard'));
        $this->assertTrue(Route::has('karyawan.transaksi.index'));
        $this->assertTrue(Route::has('karyawan.transaksi.create'));
        $this->assertTrue(Route::has('karyawan.transaksi.store'));
        $this->assertTrue(Route::has('karyawan.produk.index'));
        $this->assertTrue(Route::has('karyawan.produk.create'));
        $this->assertTrue(Route::has('karyawan.produk.store'));
        $this->assertTrue(Route::has('karyawan.produk.edit'));
        $this->assertTrue(Route::has('karyawan.produk.update'));
        $this->assertTrue(Route::has('karyawan.produk.destroy'));
        $this->assertTrue(Route::has('karyawan.stok.index'));
        $this->assertTrue(Route::has('karyawan.stok-masuk.index'));
        $this->assertTrue(Route::has('karyawan.stok-masuk.create'));
        $this->assertTrue(Route::has('karyawan.stok-masuk.store'));
        $this->assertTrue(Route::has('karyawan.logout'));
        $this->assertTrue(Route::has('pelanggan.dashboard'));
        $this->assertTrue(Route::has('pelanggan.login'));
        $this->assertTrue(Route::has('pelanggan.register'));
        $this->assertTrue(Route::has('pelanggan.logout'));
        $this->assertTrue(Route::has('katalog.index'));
        $this->assertTrue(Route::has('rekomendasi.index'));
        $this->assertTrue(Route::has('laporan-penjualan.index'));
    }

    public function test_karyawan_product_forms_post_to_employee_routes(): void
    {
        $employee = User::factory()->create([
            'role' => 'karyawan_toko',
        ]);

        $this->actingAs($employee)
            ->from(route('karyawan.produk.create'))
            ->post(route('karyawan.produk.store'), [
                'nama_produk' => 'Beras Karyawan Test',
                'jenis_beras' => 'Premium',
                'kualitas' => 'Grade A',
                'berat_kg' => 5,
                'harga' => 15000,
                'stok' => 10,
                'deskripsi' => 'Produk test untuk validasi route karyawan.',
            ])
            ->assertRedirect(route('karyawan.produk.index'));

        $produk = Produk::query()->firstOrFail();

        $this->actingAs($employee)
            ->from(route('karyawan.produk.edit', $produk))
            ->put(route('karyawan.produk.update', $produk), [
                'nama_produk' => 'Beras Karyawan Test Update',
                'jenis_beras' => 'Premium',
                'kualitas' => 'Grade A',
                'berat_kg' => 5,
                'harga' => 16000,
                'stok' => 12,
                'deskripsi' => 'Produk test untuk validasi route karyawan.',
                'keterangan_penyesuaian' => 'Update data uji',
            ])
            ->assertRedirect(route('karyawan.produk.index'));
    }

    public function test_public_auth_pages_are_accessible(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Login Pengelola')
            ->assertSee('Login Owner')
            ->assertSee(route('admin.login'), false)
            ->assertSee('Login Karyawan')
            ->assertSee(route('karyawan.login'), false)
            ->assertSee('Masuk')
            ->assertSee(route('pelanggan.login'), false);

        $this->get(route('pelanggan.login'))->assertOk();
        $this->get(route('pelanggan.register'))->assertOk();
        $this->get(route('admin.login'))->assertOk();
        $this->get(route('karyawan.login'))->assertOk();
    }

    public function test_admin_dashboard_requires_authentication(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_session_remains_admin_across_home_and_customer_login(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('beranda'))
            ->assertOk()
            ->assertSee(route('admin.logout'), false)
            ->assertDontSee(route('pelanggan.login'), false);

        $this->get(route('pelanggan.login'))
            ->assertRedirect(route('owner.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_customer_session_remains_customer_across_home_and_admin_login(): void
    {
        $customer = User::factory()->create([
            'role' => 'pelanggan',
        ]);

        $this->actingAs($customer)
            ->get(route('beranda'))
            ->assertOk()
            ->assertDontSee('Akun pelanggan')
            ->assertSee($customer->name)
            ->assertSee('Dashboard Pelanggan')
            ->assertSee('Riwayat Pesanan')
            ->assertSee('Keranjang')
            ->assertSee('Keluar')
            ->assertSee(route('pelanggan.dashboard'), false)
            ->assertSee(route('pesanan.index'), false)
            ->assertSee(route('keranjang.index'), false)
            ->assertSee(route('pelanggan.logout'), false)
            ->assertDontSee(route('admin.dashboard'), false)
            ->assertDontSee(route('admin.login'), false);

        $this->get(route('admin.login'))
            ->assertRedirect(route('pelanggan.dashboard'));

        $this->assertAuthenticatedAs($customer);
    }

    public function test_owner_login_redirects_to_owner_dashboard(): void
    {
        $owner = User::factory()->create([
            'email' => 'owner-login@example.com',
            'password' => 'password123',
            'role' => 'owner',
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
            'role' => 'karyawan_toko',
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
            'role' => 'pelanggan',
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
            'role' => 'owner',
        ]);
        $employee = User::factory()->create([
            'email' => 'karyawan-redirect@example.com',
            'password' => 'password123',
            'role' => 'karyawan_toko',
        ]);
        $customer = User::factory()->create([
            'email' => 'customer-redirect@example.com',
            'password' => 'password123',
            'role' => 'pelanggan',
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

    public function test_store_employee_pages_include_safe_back_navigation(): void
    {
        $employee = User::factory()->create([
            'role' => 'karyawan_toko',
        ]);

        $this->actingAs($employee)
            ->get(route('karyawan.produk.index'))
            ->assertOk()
            ->assertSee('← Kembali', false)
            ->assertSee(route('karyawan.dashboard'), false)
            ->assertDontSee(route('owner.dashboard'), false);

        $this->actingAs($employee)
            ->get(route('karyawan.transaksi.index'))
            ->assertOk()
            ->assertSee('← Kembali', false)
            ->assertSee(route('karyawan.dashboard'), false)
            ->assertDontSee(route('owner.dashboard'), false);
    }

    public function test_store_employee_cannot_access_owner_dashboard(): void
    {
        $employee = User::factory()->create([
            'role' => 'karyawan_toko',
        ]);

        $this->actingAs($employee)
            ->get(route('owner.dashboard'))
            ->assertRedirect(route('karyawan.dashboard'));
    }

    public function test_customer_cannot_access_store_employee_dashboard(): void
    {
        $customer = User::factory()->create([
            'role' => 'pelanggan',
        ]);

        $this->actingAs($customer)
            ->get(route('karyawan.dashboard'))
            ->assertRedirect(route('pelanggan.dashboard'));
    }

    public function test_guests_cannot_access_dashboard_pages(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('owner.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('karyawan.dashboard'))->assertRedirect(route('karyawan.login'));
        $this->get(route('pelanggan.dashboard'))->assertRedirect(route('pelanggan.login', ['redirect' => route('pelanggan.dashboard')]));
    }

    public function test_admin_logout_ends_admin_session(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_customer_logout_ends_customer_session(): void
    {
        $customer = User::factory()->create([
            'role' => 'pelanggan',
        ]);

        $this->actingAs($customer)
            ->post(route('pelanggan.logout'))
            ->assertRedirect(route('beranda'));

        $this->assertGuest();
    }

    public function test_failed_role_specific_logins_leave_guest_unauthenticated(): void
    {
        $customerEmail = 'failed-customer-login-'.uniqid().'@example.com';
        User::factory()->create([
            'email' => $customerEmail,
            'password' => 'password123',
            'role' => 'pelanggan',
        ]);

        $this->post(route('admin.login.process'), [
            'email' => $customerEmail,
            'password' => 'password123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $adminEmail = 'failed-admin-login-'.uniqid().'@example.com';
        User::factory()->create([
            'email' => $adminEmail,
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->post(route('pelanggan.login.process'), [
            'email' => $adminEmail,
            'password' => 'password123',
        ])->assertRedirect(route('pelanggan.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_login_rate_limit_recovers_after_fifteen_minutes(): void
    {
        $loginData = [
            'email' => 'admin-limit@example.com',
            'password' => 'wrong-password',
        ];

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->from(route('admin.login'))
                ->post(route('admin.login.process'), $loginData)
                ->assertRedirect(route('admin.login'))
                ->assertSessionHasErrors('email');
        }

        $this->post(route('admin.login.process'), $loginData)
            ->assertTooManyRequests();

        $this->travel(16)->minutes();

        $this->from(route('admin.login'))
            ->post(route('admin.login.process'), $loginData)
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');
    }

    public function test_customer_login_rate_limit_recovers_after_fifteen_minutes(): void
    {
        $loginData = [
            'email' => 'customer-limit@example.com',
            'password' => 'wrong-password',
        ];

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->from(route('pelanggan.login'))
                ->post(route('pelanggan.login.process'), $loginData)
                ->assertRedirect(route('pelanggan.login'))
                ->assertSessionHasErrors('email');
        }

        $this->post(route('pelanggan.login.process'), $loginData)
            ->assertTooManyRequests();

        $this->travel(16)->minutes();

        $this->from(route('pelanggan.login'))
            ->post(route('pelanggan.login.process'), $loginData)
            ->assertRedirect(route('pelanggan.login'))
            ->assertSessionHasErrors('email');
    }

    public function test_login_routes_share_an_ip_wide_rate_limit(): void
    {
        for ($attempt = 1; $attempt <= 30; $attempt++) {
            $route = $attempt % 2 === 0
                ? route('admin.login.process')
                : route('pelanggan.login.process');

            $this->post($route, [
                'email' => 'ip-limit-'.$attempt.'@example.com',
                'password' => 'wrong-password',
            ])->assertRedirect();
        }

        $this->post(route('admin.login.process'), [
            'email' => 'ip-limit-next@example.com',
            'password' => 'wrong-password',
        ])->assertTooManyRequests();
    }

    public function test_admin_login_failure_message_does_not_disclose_account_role(): void
    {
        $customer = User::factory()->create([
            'email' => 'wrong-role-admin-login@example.com',
            'password' => 'password123',
            'role' => 'pelanggan',
        ]);

        $this->from(route('admin.login'))
            ->followingRedirects()
            ->post(route('admin.login.process'), [
                'email' => 'unknown-admin-login@example.com',
                'password' => 'wrong-password',
            ])
            ->assertOk()
            ->assertSeeText('Email atau password yang dimasukkan salah.')
            ->assertDontSeeText('Akun ini tidak memiliki akses admin.');

        $this->from(route('admin.login'))
            ->followingRedirects()
            ->post(route('admin.login.process'), [
                'email' => $customer->email,
                'password' => 'password123',
            ])
            ->assertOk()
            ->assertSeeText('Email atau password yang dimasukkan salah.')
            ->assertDontSeeText('Akun ini tidak memiliki akses admin.');

        $this->assertGuest();
    }

    public function test_customer_login_failure_message_does_not_disclose_account_role(): void
    {
        $admin = User::factory()->create([
            'email' => 'wrong-role-customer-login@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->from(route('pelanggan.login'))
            ->followingRedirects()
            ->post(route('pelanggan.login.process'), [
                'email' => 'unknown-customer-login@example.com',
                'password' => 'wrong-password',
            ])
            ->assertOk()
            ->assertSeeText('Email atau kata sandi tidak sesuai.')
            ->assertDontSeeText('Gunakan halaman login yang sesuai dengan akun Anda.');

        $this->from(route('pelanggan.login'))
            ->followingRedirects()
            ->post(route('pelanggan.login.process'), [
                'email' => $admin->email,
                'password' => 'password123',
            ])
            ->assertOk()
            ->assertSeeText('Email atau kata sandi tidak sesuai.')
            ->assertDontSeeText('Gunakan halaman login yang sesuai dengan akun Anda.');

        $this->assertGuest();
    }

    public function test_customer_routes_redirect_guest_to_customer_login(): void
    {
        $this->get(route('katalog.index'))
            ->assertRedirect(route('pelanggan.login', ['redirect' => url('/katalog')]));

        $this->get(route('rekomendasi.index'))
            ->assertRedirect(route('pelanggan.login', ['redirect' => url('/rekomendasi-beras')]));
    }

    public function test_customer_login_redirects_to_customer_dashboard_after_success(): void
    {
        $email = 'customer-'.uniqid().'@example.com';

        $customer = User::factory()->create([
            'name' => 'Pelanggan Test',
            'email' => $email,
            'password' => 'password123',
            'role' => 'pelanggan',
        ]);

        $this->post(route('pelanggan.login.process'), [
            'email' => $email,
            'password' => 'password123',
            'redirect' => route('katalog.index'),
        ])->assertRedirect(route('pelanggan.dashboard'));

        $this->assertAuthenticatedAs($customer);
    }

    public function test_login_redirects_follow_database_role_not_browser_targets(): void
    {
        $admin = User::factory()->create([
            'email' => 'role-admin-'.uniqid().'@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);
        $customer = User::factory()->create([
            'email' => 'role-customer-'.uniqid().'@example.com',
            'password' => 'password123',
            'role' => 'pelanggan',
        ]);

        $this->withSession(['url.intended' => route('pelanggan.dashboard')])
            ->post(route('admin.login.process'), [
                'email' => $admin->email,
                'password' => 'password123',
            ])
            ->assertRedirect(route('owner.dashboard'));
        $this->assertAuthenticatedAs($admin);

        Auth::logout();

        $this->withSession(['url.intended' => route('owner.dashboard')])
            ->post(route('pelanggan.login.process'), [
                'email' => $customer->email,
                'password' => 'password123',
                'redirect' => route('owner.dashboard'),
            ])
            ->assertRedirect(route('pelanggan.dashboard'));
        $this->assertAuthenticatedAs($customer);
    }

    public function test_customer_login_rejects_protocol_relative_redirects(): void
    {
        $email = 'customer-redirect-'.uniqid().'@example.com';

        User::factory()->create([
            'name' => 'Pelanggan Redirect',
            'email' => $email,
            'password' => 'password123',
            'role' => 'pelanggan',
        ]);

        $this->post(route('pelanggan.login.process'), [
            'email' => $email,
            'password' => 'password123',
            'redirect' => '//attacker.example/path',
        ])->assertRedirect(route('pelanggan.dashboard'));
    }

    public function test_customer_login_rejects_script_scheme_redirects(): void
    {
        $email = 'customer-script-redirect-'.uniqid().'@example.com';

        User::factory()->create([
            'name' => 'Pelanggan Redirect',
            'email' => $email,
            'password' => 'password123',
            'role' => 'pelanggan',
        ]);

        $this->post(route('pelanggan.login.process'), [
            'email' => $email,
            'password' => 'password123',
            'redirect' => 'javascript:alert(1)',
        ])->assertRedirect(route('pelanggan.dashboard'));
    }

    public function test_authenticated_customer_is_redirected_from_admin_login(): void
    {
        $customer = User::factory()->create([
            'role' => 'pelanggan',
        ]);

        $response = $this->actingAs($customer)
            ->get(route('admin.login'))
            ->assertRedirect(route('pelanggan.dashboard'));

        $this->assertAuthenticatedAs($customer);
    }

    public function test_customer_credentials_posted_to_admin_login_preserve_customer_session(): void
    {
        $email = 'customer-admin-login-'.uniqid().'@example.com';
        $customer = User::factory()->create([
            'email' => $email,
            'password' => 'password123',
            'role' => 'pelanggan',
        ]);

        $response = $this->actingAs($customer)
            ->post(route('admin.login.process'), [
                'email' => $email,
                'password' => 'password123',
            ])
            ->assertRedirect(route('pelanggan.dashboard'));

        $this->assertAuthenticatedAs($customer);
    }

    public function test_admin_session_is_preserved_on_customer_auth_posts(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);
        $customerEmail = 'customer-auth-post-'.uniqid().'@example.com';
        User::factory()->create([
            'email' => $customerEmail,
            'password' => 'password123',
            'role' => 'pelanggan',
        ]);

        $this->actingAs($admin)
            ->post(route('pelanggan.login.process'), [
                'email' => $customerEmail,
                'password' => 'password123',
            ])
            ->assertRedirect(route('owner.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->post(route('pelanggan.register.process'), [
            'name' => 'Pelanggan Baru',
            'email' => 'new-customer-'.uniqid().'@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('owner.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->post(route('admin.login.process'), [
            'email' => $customerEmail,
            'password' => 'password123',
        ])->assertRedirect(route('owner.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_logged_in_customer_can_access_customer_routes(): void
    {
        $email = 'customer-access-'.uniqid().'@example.com';

        $customer = User::factory()->create([
            'name' => 'Pelanggan Akses',
            'email' => $email,
            'password' => 'password123',
            'role' => 'pelanggan',
        ]);

        $this->actingAs($customer)
            ->get(route('pelanggan.dashboard'))
            ->assertOk();

        $this->actingAs($customer)
            ->get(route('katalog.index'))
            ->assertOk();

        $this->actingAs($customer)
            ->get(route('rekomendasi.index'))
            ->assertOk()
            ->assertSee(route('katalog.index'), false)
            ->assertDontSee('href="'.route('produk.index').'"', false);
    }

    public function test_logged_in_admin_can_access_recommendation_feature(): void
    {
        $email = 'admin-rekomendasi-'.uniqid().'@example.com';

        $admin = User::factory()->create([
            'name' => 'Admin Rekomendasi',
            'email' => $email,
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('rekomendasi.index'))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('rekomendasi.proses'), [
                'jenis_beras' => 'Pera',
                'kualitas' => 'Premium',
                'anggaran' => 500000,
                'jumlah' => 10,
            ])
            ->assertOk();
    }

    public function test_admin_and_customer_access_is_separated(): void
    {
        $adminEmail = 'admin-access-'.uniqid().'@example.com';
        $customerEmail = 'customer-access-'.uniqid().'@example.com';

        $admin = User::factory()->create([
            'name' => 'Admin Access',
            'email' => $adminEmail,
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $customer = User::factory()->create([
            'name' => 'Customer Access',
            'email' => $customerEmail,
            'password' => 'password123',
            'role' => 'pelanggan',
        ]);

        $this->actingAs($admin)
            ->get(route('pelanggan.dashboard'))
            ->assertRedirect(route('owner.dashboard'));

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('pelanggan.dashboard'));

        $this->actingAs($admin)
            ->get(route('rekomendasi.index'))
            ->assertOk();
    }

    public function test_all_admin_routes_enforce_role_access(): void
    {
        $produk = Produk::create([
            'nama_produk' => 'Produk Akses Route',
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'berat_kg' => 5,
            'harga' => 15000,
            'stok' => 10,
        ]);

        $adminGetRoutes = [
            route('admin.dashboard'),
            route('produk.index'),
            route('produk.create'),
            route('produk.edit', $produk),
            route('stok-masuk.index'),
            route('stok-masuk.create'),
            route('transaksi.index'),
            route('transaksi.create'),
            route('laporan-penjualan.index'),
        ];

        $adminWriteRoutes = [
            ['POST', route('produk.store')],
            ['PUT', route('produk.update', $produk)],
            ['DELETE', route('produk.destroy', $produk)],
            ['POST', route('stok-masuk.store')],
            ['POST', route('transaksi.store')],
        ];

        foreach ($adminGetRoutes as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }

        foreach ($adminWriteRoutes as [$method, $url]) {
            $this->call($method, $url)->assertRedirect(route('admin.login'));
        }

        $customer = User::factory()->create([
            'role' => 'pelanggan',
        ]);

        $this->actingAs($customer);

        foreach ($adminGetRoutes as $url) {
            $this->get($url)->assertRedirect(route('pelanggan.dashboard'));
        }

        foreach ($adminWriteRoutes as [$method, $url]) {
            $this->call($method, $url)
                ->assertRedirect(route('pelanggan.dashboard'));
        }

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        foreach ($adminGetRoutes as $url) {
            $this->get($url)->assertOk();
        }
    }
}
