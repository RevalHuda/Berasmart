<?php

namespace Tests\Feature;

use App\Models\PergerakanStok;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class ProdukImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_product_with_server_named_image(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post(route('produk.store'), [
            ...$this->productData(),
            'gambar' => UploadedFile::fake()->image('beras-asli.jpg'),
        ]);

        $response->assertRedirect(route('produk.index'));
        $produk = Produk::firstOrFail();
        $this->assertStringStartsWith('produk/', $produk->gambar);
        $this->assertNotSame('beras-asli.jpg', basename($produk->gambar));
        Storage::disk('public')->assertExists($produk->gambar);
    }

    public function test_product_creation_succeeds_without_an_image(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin())
            ->post(route('produk.store'), $this->productData());

        $response->assertRedirect(route('produk.index'));
        $this->assertDatabaseHas('produk', [
            'nama_produk' => 'Produk Foto Opsional',
            'gambar' => null,
        ]);
        $this->assertSame([], Storage::disk('public')->allFiles('produk'));
    }

    public function test_product_creation_rejects_an_image_over_two_megabytes(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin())
            ->from(route('produk.create'))
            ->post(route('produk.store'), [
                ...$this->productData(),
                'gambar' => UploadedFile::fake()->image('beras.jpg')->size(2049),
            ]);

        $response->assertSessionHasErrors('gambar');
        $this->assertDatabaseCount('produk', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('produk'));
    }

    public function test_product_creation_rejects_non_image_file_types(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin())
            ->from(route('produk.create'))
            ->post(route('produk.store'), [
                ...$this->productData(),
                'gambar' => UploadedFile::fake()->create('foto.jpg', 10, 'text/plain'),
            ]);

        $response->assertSessionHasErrors('gambar');
        $this->assertDatabaseCount('produk', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('produk'));
    }

    public function test_product_creation_rejects_image_with_disallowed_filename_extension(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin())
            ->from(route('produk.create'))
            ->post(route('produk.store'), [
                ...$this->productData(),
                'gambar' => UploadedFile::fake()->image('foto.svg'),
            ]);

        $response->assertSessionHasErrors('gambar');
        $this->assertDatabaseCount('produk', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('produk'));
    }

    public function test_product_update_without_a_new_image_keeps_the_existing_image(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        Storage::disk('public')->put('produk/foto-lama.jpg', 'foto');
        $produk = $this->product(['gambar' => 'produk/foto-lama.jpg']);

        $response = $this->actingAs($admin)->put(
            route('produk.update', $produk),
            [...$this->productData(), 'stok' => $produk->stok],
        );

        $response->assertRedirect(route('produk.index'));
        $this->assertSame('produk/foto-lama.jpg', $produk->fresh()->gambar);
        Storage::disk('public')->assertExists('produk/foto-lama.jpg');
    }

    public function test_replacing_a_product_image_updates_the_path_and_removes_the_unreferenced_file(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        Storage::disk('public')->put('produk/foto-lama.jpg', 'foto lama');
        $produk = $this->product(['gambar' => 'produk/foto-lama.jpg']);

        $response = $this->actingAs($admin)->put(
            route('produk.update', $produk),
            [
                ...$this->productData(),
                'stok' => $produk->stok,
                'gambar' => UploadedFile::fake()->image('foto-baru.png'),
            ],
        );

        $response->assertRedirect(route('produk.index'));
        $pathBaru = $produk->fresh()->gambar;
        $this->assertNotSame('produk/foto-lama.jpg', $pathBaru);
        Storage::disk('public')->assertExists($pathBaru);
        Storage::disk('public')->assertMissing('produk/foto-lama.jpg');
    }

    public function test_replacing_a_shared_image_keeps_the_file_for_the_other_product(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        Storage::disk('public')->put('produk/foto-bersama.jpg', 'foto');
        $produk = $this->product(['gambar' => 'produk/foto-bersama.jpg']);
        $this->product([
            'nama_produk' => 'Produk Foto Bersama Lain',
            'gambar' => 'produk/foto-bersama.jpg',
        ]);

        $response = $this->actingAs($admin)->put(
            route('produk.update', $produk),
            [
                ...$this->productData(),
                'stok' => $produk->stok,
                'gambar' => UploadedFile::fake()->image('foto-baru.png'),
            ],
        );

        $response->assertRedirect(route('produk.index'));
        Storage::disk('public')->assertExists('produk/foto-bersama.jpg');
    }

    public function test_deleting_a_product_removes_its_unshared_image(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        Storage::disk('public')->put('produk/foto-hapus.jpg', 'foto');
        $produk = $this->product(['gambar' => 'produk/foto-hapus.jpg']);

        $response = $this->actingAs($admin)->delete(route('produk.destroy', $produk));

        $response->assertRedirect(route('produk.index'));
        $this->assertDatabaseMissing('produk', ['id' => $produk->id]);
        Storage::disk('public')->assertMissing('produk/foto-hapus.jpg');
    }

    public function test_deleting_a_product_keeps_an_image_referenced_by_another_product(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        Storage::disk('public')->put('produk/foto-berbagi.jpg', 'foto');
        $produk = $this->product(['gambar' => 'produk/foto-berbagi.jpg']);
        $produkLain = $this->product([
            'nama_produk' => 'Produk Berbagi Foto Lain',
            'gambar' => 'produk/foto-berbagi.jpg',
        ]);

        $response = $this->actingAs($admin)->delete(route('produk.destroy', $produk));

        $response->assertRedirect(route('produk.index'));
        $this->assertModelExists($produkLain->fresh());
        Storage::disk('public')->assertExists('produk/foto-berbagi.jpg');
    }

    public function test_products_without_images_render_a_placeholder_in_both_catalogs(): void
    {
        $admin = $this->admin();
        $customer = User::factory()->create([
            'name' => 'Pelanggan Gambar',
            'email' => 'pelanggan-gambar@example.test',
            'password' => 'password123',
            'role' => 'pelanggan',
        ]);
        $this->product();

        $this->actingAs($admin)
            ->get(route('produk.index'))
            ->assertOk()
            ->assertSee('Foto belum tersedia');

        $this->actingAs($customer)
            ->get(route('katalog.index'))
            ->assertOk()
            ->assertSee('Foto belum tersedia');
    }

    public function test_customer_cannot_access_product_image_crud_routes(): void
    {
        $customer = User::factory()->create([
            'name' => 'Pelanggan Tidak Berwenang',
            'email' => 'pelanggan-tidak-berwenang@example.test',
            'password' => 'password123',
            'role' => 'pelanggan',
        ]);

        $this->actingAs($customer)
            ->get(route('produk.create'))
            ->assertRedirect(route('pelanggan.dashboard'));

        $this->post(route('produk.store'), $this->productData())
            ->assertRedirect(route('pelanggan.dashboard'));

        $this->assertDatabaseCount('produk', 0);
    }

    public function test_database_failure_after_upload_removes_the_new_file_and_product(): void
    {
        Storage::fake('public');
        PergerakanStok::creating(fn () => throw new RuntimeException('Simulated stock history insert failure.'));

        $response = $this->actingAs($this->admin())->post(route('produk.store'), [
            ...$this->productData(),
            'stok' => 1,
            'gambar' => UploadedFile::fake()->image('beras.jpg'),
        ]);

        $response->assertServerError();
        $this->assertDatabaseCount('produk', 0);
        $this->assertDatabaseCount('pergerakan_stoks', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('produk'));
    }

    private function admin(): User
    {
        return User::factory()->create([
            'name' => 'Admin Foto Produk',
            'email' => 'admin-foto@example.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);
    }

    private function productData(): array
    {
        return [
            'nama_produk' => 'Produk Foto Opsional',
            'jenis_beras' => 'Pandan Wangi',
            'kualitas' => 'Premium',
            'berat_kg' => 5,
            'harga' => 15000,
            'stok' => 0,
            'deskripsi' => 'Produk untuk pengujian foto.',
        ];
    }

    private function product(array $overrides = []): Produk
    {
        return Produk::create([
            ...$this->productData(),
            ...$overrides,
        ]);
    }
}
