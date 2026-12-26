<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\MenuItem;
use App\Models\Reservation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use DatabaseMigrations;

    public function test_panel_tertutup_untuk_selain_admin(): void
    {
        $pages = ['/admin', '/admin/reservasi', '/admin/menu', '/admin/kategori', '/admin/meja', '/admin/pengguna'];
        foreach ($pages as $page) {
            $this->get($page)->assertRedirect('/masuk');
        }
        $this->actingAs(User::factory()->create());
        foreach ($pages as $page) {
            $this->get($page)->assertForbidden();
        }
        $this->post('/admin/meja', ['number' => '9', 'capacity' => 2, 'area' => 'x'])->assertForbidden();
    }

    public function test_semua_halaman_admin_terbuka(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('role', 'admin')->first());
        foreach (['', '/reservasi', '/reservasi/create', '/menu', '/menu/create', '/menu/1/edit', '/kategori', '/meja', '/meja/create', '/meja/1/edit', '/pengguna', '/pengguna/1/edit', '?tanggal=rusak'] as $path) {
            $this->get('/admin'.$path)->assertOk();
        }
    }

    public function test_pendaftaran_tidak_bisa_menyisipkan_peran_admin(): void
    {
        $this->post('/daftar', [
            'name' => 'Nakal', 'username' => 'nakal', 'email' => 'nakal@contoh.test', 'role' => 'admin',
            'password' => 'sandi-panjang', 'password_confirmation' => 'sandi-panjang',
        ])->assertRedirect('/');
        $user = User::sole();
        $this->assertSame('customer', $user->fresh()->role);
        $this->assertTrue(Hash::check('sandi-panjang', $user->password));
    }

    public function test_login_dengan_nama_pengguna_atau_email_dan_dibatasi(): void
    {
        $user = User::factory()->admin()->create(['username' => 'bos']);
        $this->post('/masuk', ['login' => 'bos', 'password' => 'password-uji'])->assertRedirect('/admin');
        $this->post('/keluar');
        $this->post('/masuk', ['login' => $user->email, 'password' => 'password-uji'])->assertRedirect('/admin');
        $this->post('/keluar');
        for ($i = 0; $i < 6; $i++) {
            $this->post('/masuk', ['login' => 'bos', 'password' => 'salah']);
        }
        $this->post('/masuk', ['login' => 'bos', 'password' => 'password-uji']);
        $this->assertGuest();
    }

    public function test_menu_bisa_ditambah_diubah_dan_dihapus_beserta_fotonya(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $category = Category::create(['name' => 'Makanan']);
        $data = ['category_id' => $category->id, 'name' => 'Gnocchi', 'price' => 85000, 'is_available' => 1];

        $this->post('/admin/menu', $data + ['photo' => UploadedFile::fake()->create('jahat.php', 5)])->assertSessionHasErrors('photo');
        $this->post('/admin/menu', $data + ['photo' => UploadedFile::fake()->image('foto.jpg')])->assertSessionHasNoErrors();

        $item = MenuItem::sole();
        $path = public_path($item->image);
        $this->assertFileExists($path);
        $this->get('/menu')->assertSee('Gnocchi')->assertSee('Rp 85.000');

        $this->put("/admin/menu/{$item->id}", ['is_available' => 0] + $data)->assertRedirect();
        $this->get('/menu')->assertDontSee('Rp 85.000');

        $this->delete("/admin/kategori/{$category->id}")->assertSessionHas('error');
        $this->delete("/admin/menu/{$item->id}")->assertRedirect();
        $this->assertFileDoesNotExist($path);
        $this->assertDatabaseEmpty('menu_items');
    }

    public function test_admin_mengelola_reservasi_dan_bentrok_tetap_dicegah(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $table = DiningTable::create(['number' => '1', 'capacity' => 4]);
        $data = ['date' => today()->addDay()->toDateString(), 'time' => '19:00', 'guests' => 2, 'dining_table_id' => $table->id,
            'name' => 'Wayan', 'phone' => '081234567890', 'status' => 'confirmed'];

        $this->post('/admin/reservasi', $data)->assertSessionHasNoErrors();
        $first = Reservation::sole();
        $this->patch("/admin/reservasi/{$first->id}/status", ['status' => 'cancelled']);
        $this->post('/admin/reservasi', ['name' => 'Made'] + $data)->assertSessionHasNoErrors();

        // Mengaktifkan lagi yang batal akan menabrak reservasi baru, jadi harus ditolak.
        $this->patch("/admin/reservasi/{$first->id}/status", ['status' => 'confirmed'])->assertSessionHasErrors('dining_table_id');
        $this->put("/admin/reservasi/{$first->id}", ['status' => 'cancelled', 'notes' => 'telepon'] + $data)->assertSessionHasNoErrors();
        $this->delete("/admin/meja/{$table->id}")->assertSessionHas('error');
        $this->get('/admin?tanggal='.$data['date'])->assertSee('Made')->assertDontSee('Wayan');
    }

    public function test_admin_tidak_bisa_mengunci_diri_sendiri(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->put("/admin/pengguna/{$admin->id}", ['role' => 'customer', 'name' => 'a', 'username' => 'a', 'email' => 'a@a.test'])->assertSessionHasErrors('role');
        $this->delete("/admin/pengguna/{$admin->id}")->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->isAdmin());
    }
}
