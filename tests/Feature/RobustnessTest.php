<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** Memastikan tidak ada halaman yang berakhir error 500, apa pun masukannya. */
class RobustnessTest extends TestCase
{
    use DatabaseMigrations;

    private User $guest;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->guest = User::factory()->create();
        $this->admin = User::where('role', 'admin')->first();

        foreach (['pending', 'confirmed', 'completed', 'cancelled', 'no_show'] as $i => $status) {
            $start = $status === 'completed' ? now()->subDays(2) : now()->addDays($i + 1)->setTime(19, 0);
            $reservation = Reservation::create([
                'user_id' => $this->guest->id, 'dining_table_id' => $i + 1, 'name' => 'Ayu', 'phone' => '081234567890',
                'guests' => 2, 'starts_at' => $start, 'ends_at' => $start->copy()->addHours(2), 'status' => $status,
            ]);
        }
        Review::create(['reservation_id' => 3, 'name' => 'Ayu', 'rating' => 4, 'body' => 'Enak sekali.', 'is_published' => true]);
    }

    /** Semua route GET milik aplikasi dibuka sebagai tamu umum, pelanggan, dan admin. */
    public function test_semua_halaman_get_tidak_pernah_500(): void
    {
        $routes = collect(Route::getRoutes()->getRoutes())
            ->filter(fn (RoutingRoute $route) => in_array('GET', $route->methods()) && ! str_starts_with($route->uri(), '_ignition'));
        $this->assertGreaterThan(20, $routes->count());

        foreach ([null, $this->guest, $this->admin] as $user) {
            foreach ($routes as $route) {
                foreach (['', '?q[]=1&tanggal[]=2&status[]=3&page[]=4&email[]=5&kategori[]=6&date[]=7&guests[]=8&time[]=9', '?q=%25%27"&tanggal=2026-13-45&status=xx&page=-5&date=2026-02-31&time=25:99&guests=-1'] as $query) {
                    $uri = '/'.preg_replace('/\{\w+\}/', '1', $route->uri()).$query;
                    $user ? $this->actingAs($user) : auth()->logout();
                    $status = $this->get($uri)->status();
                    $this->assertLessThan(500, $status, "$uri menghasilkan $status untuk ".($user->role ?? 'pengunjung'));
                }
            }
        }
    }

    /** Semua form dikirim kosong dan dengan array di tempat teks, lalu halaman asalnya dibuka lagi. */
    public function test_form_dengan_masukan_rusak_tidak_pernah_500(): void
    {
        $fields = ['name', 'username', 'email', 'phone', 'password', 'password_confirmation', 'current_password', 'login', 'token',
            'date', 'time', 'guests', 'dining_table_id', 'notes', 'status', 'category_id', 'price', 'description', 'photo',
            'sort_order', 'number', 'capacity', 'area', 'role', 'rating', 'body', 'is_published', 'is_active', 'is_available'];
        $forms = [
            [null, 'post', '/masuk', '/masuk'], [null, 'post', '/daftar', '/daftar'], [null, 'post', '/lupa-sandi', '/lupa-sandi'],
            [null, 'post', '/atur-ulang-sandi', '/atur-ulang-sandi/abc'],
            [$this->guest, 'post', '/reservasi', '/reservasi?date='.today()->addDay()->toDateString().'&time=19:00&guests=2'],
            [$this->guest, 'put', '/akun', '/akun'], [$this->guest, 'put', '/akun/sandi', '/akun'],
            [$this->guest, 'post', '/reservasi-saya/3/ulasan', '/reservasi-saya'],
            [$this->admin, 'post', '/admin/reservasi', '/admin/reservasi/create'], [$this->admin, 'put', '/admin/reservasi/1', '/admin/reservasi/1/edit'],
            [$this->admin, 'patch', '/admin/reservasi/1/status', '/admin'],
            [$this->admin, 'post', '/admin/menu', '/admin/menu/create'], [$this->admin, 'put', '/admin/menu/1', '/admin/menu/1/edit'],
            [$this->admin, 'post', '/admin/kategori', '/admin/kategori'], [$this->admin, 'put', '/admin/kategori/1', '/admin/kategori'],
            [$this->admin, 'post', '/admin/meja', '/admin/meja/create'], [$this->admin, 'put', '/admin/meja/1', '/admin/meja/1/edit'],
            [$this->admin, 'put', '/admin/pengguna/2', '/admin/pengguna/2/edit'],
        ];

        foreach ($forms as [$user, $method, $action, $page]) {
            foreach ([[], array_fill_keys($fields, ['x' => 'y']), array_fill_keys($fields, str_repeat('é"<', 400))] as $body) {
                $user ? $this->actingAs($user) : auth()->logout();
                $status = $this->from($page)->{$method}($action, $body)->status();
                $this->assertLessThan(500, $status, "$method $action menghasilkan $status");
                $this->assertLessThan(500, $this->get($page)->status(), "$page setelah $action");
            }
        }
    }

    public function test_kategori_dengan_alamat_sama_ditolak_dengan_pesan(): void
    {
        $this->actingAs($this->admin)->post('/admin/kategori', ['name' => 'Makanan!'])->assertSessionHasErrors('slug');
        $this->put('/admin/kategori/1', ['name' => 'Makanan', 'sort_order' => 9])->assertSessionHasNoErrors();
        $this->assertSame(9, Category::find(1)->sort_order);
    }

    public function test_reservasi_lama_tetap_bisa_diurus_setelah_mejanya_dinonaktifkan(): void
    {
        DiningTable::find(1)->update(['is_active' => false, 'capacity' => 1]);
        $this->actingAs($this->admin)->patch('/admin/reservasi/1/status', ['status' => 'confirmed'])->assertSessionHasNoErrors();
        $this->assertSame('confirmed', Reservation::find(1)->status->value);
    }

    public function test_bentrok_dari_dashboard_menampilkan_alasannya(): void
    {
        $clash = Reservation::find(1)->replicate(['code'])->fill(['status' => 'cancelled']);
        $clash->save();
        $this->actingAs($this->admin)->from('/admin')->followingRedirects()
            ->patch("/admin/reservasi/{$clash->id}/status", ['status' => 'confirmed'])->assertSee('Meja ini tidak tersedia');
    }

    public function test_reservasi_saya_terbuka_sebelum_tabel_ulasan_ada(): void
    {
        Schema::drop('reviews');
        $this->actingAs($this->guest)->get('/reservasi-saya')->assertOk()->assertSee('Reservasi saya');
    }
}
