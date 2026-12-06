<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_creates_admin_with_hashed_password_that_can_authenticate(): void
    {
        $email = 'new-admin@berasmart.test';
        $password = 'secure-admin-password';

        $this->artisan('admin:create')
            ->expectsQuestion('Email akun admin', $email)
            ->expectsQuestion('Nama admin', 'Admin BerasMart')
            ->expectsQuestion('Password admin (minimal 12 karakter)', $password)
            ->expectsQuestion('Konfirmasi password admin', $password)
            ->expectsOutputToContain('Administrator berhasil dibuat.')
            ->doesntExpectOutputToContain($password)
            ->assertExitCode(0);

        $admin = User::query()->where('email', $email)->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertNotSame($password, $admin->password);
        $this->assertTrue(Hash::check($password, $admin->password));
        $this->assertDatabaseCount('users', 1);

        $this->post(route('admin.login.process'), [
            'email' => $email,
            'password' => $password,
        ])->assertRedirect(route('owner.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_repeating_command_does_not_duplicate_admin_or_reset_password(): void
    {
        $email = 'repeat-admin@berasmart.test';
        $password = 'first-secure-admin-password';

        $this->artisan('admin:create')
            ->expectsQuestion('Email akun admin', $email)
            ->expectsQuestion('Nama admin', 'Admin Pertama')
            ->expectsQuestion('Password admin (minimal 12 karakter)', $password)
            ->expectsQuestion('Konfirmasi password admin', $password)
            ->assertExitCode(0);

        $admin = User::query()->where('email', $email)->firstOrFail();
        $storedHash = $admin->password;

        $this->artisan('admin:create')
            ->expectsQuestion('Email akun admin', $email)
            ->expectsOutputToContain('sudah ada dan tidak diubah')
            ->doesntExpectOutputToContain($password)
            ->assertExitCode(0);

        $this->assertDatabaseCount('users', 1);
        $this->assertSame($storedHash, $admin->fresh()->password);
        $this->assertSame('Admin Pertama', $admin->fresh()->name);
    }

    public function test_customer_email_cannot_be_promoted_to_admin(): void
    {
        $customer = User::factory()->create([
            'email' => 'existing-customer@berasmart.test',
            'role' => 'pelanggan',
        ]);

        $this->artisan('admin:create')
            ->expectsQuestion('Email akun admin', $customer->email)
            ->expectsOutputToContain('sudah dimiliki akun dengan role berbeda')
            ->doesntExpectOutputToContain('Nama admin')
            ->assertExitCode(1);

        $this->assertDatabaseCount('users', 1);
        $this->assertSame('pelanggan', $customer->fresh()->role);
    }

    public function test_existing_admin_account_is_not_modified(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Lama',
            'email' => 'existing-admin@berasmart.test',
            'password' => 'existing-admin-password',
            'role' => 'admin',
        ]);
        $storedHash = $admin->password;

        $this->artisan('admin:create')
            ->expectsQuestion('Email akun admin', $admin->email)
            ->expectsOutputToContain('sudah ada dan tidak diubah')
            ->assertExitCode(0);

        $this->assertDatabaseCount('users', 1);
        $this->assertSame('admin', $admin->fresh()->role);
        $this->assertSame('Admin Lama', $admin->fresh()->name);
        $this->assertSame($storedHash, $admin->fresh()->password);
    }

    public function test_command_rejects_passwords_that_are_short_or_not_confirmed(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Email akun admin', 'short-password@berasmart.test')
            ->expectsQuestion('Nama admin', 'Admin Tidak Valid')
            ->expectsQuestion('Password admin (minimal 12 karakter)', 'short')
            ->expectsQuestion('Konfirmasi password admin', 'short')
            ->expectsOutputToContain('at least 12 characters')
            ->assertExitCode(1);

        $this->artisan('admin:create')
            ->expectsQuestion('Email akun admin', 'mismatched-password@berasmart.test')
            ->expectsQuestion('Nama admin', 'Admin Tidak Valid')
            ->expectsQuestion('Password admin (minimal 12 karakter)', 'a-long-password')
            ->expectsQuestion('Konfirmasi password admin', 'a-different-password')
            ->expectsOutputToContain('confirmation does not match')
            ->assertExitCode(1);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_non_interactive_command_reports_how_to_provision_admin(): void
    {
        $this->artisan('admin:create', ['--no-interaction' => true])
            ->expectsOutputToContain('requires an interactive terminal')
            ->assertExitCode(1);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_database_seeder_does_not_create_a_default_user(): void
    {
        $this->artisan('db:seed', ['--class' => DatabaseSeeder::class])
            ->expectsOutputToContain(
                'No default users are seeded. To create an administrator, run: php artisan admin:create'
            )
            ->assertExitCode(0);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_admin_middleware_accepts_admin_and_redirects_customers(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'pelanggan']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('pelanggan.dashboard'));
    }
}
