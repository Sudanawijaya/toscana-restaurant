<?php

namespace Tests\Feature;

use App\Models\DiningTable;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use DatabaseMigrations;

    private function reservation(User $user, string $status): Reservation
    {
        return Reservation::create([
            'user_id' => $user->id, 'name' => 'Ayu', 'phone' => '081234567890', 'guests' => 2, 'status' => $status,
            'dining_table_id' => DiningTable::create(['number' => (string) (DiningTable::count() + 1), 'capacity' => 2])->id,
            'starts_at' => now()->subDay(), 'ends_at' => now()->subDay()->addHours(2),
        ])->refresh();
    }

    public function test_ulasan_tampil_setelah_disetujui_admin(): void
    {
        $user = User::factory()->create();
        $reservation = $this->reservation($user, 'completed');
        $data = ['rating' => 5, 'body' => 'Pizzanya luar biasa enak.'];

        $this->actingAs($user)->get('/reservasi-saya')->assertSee('Tulis ulasan');
        $this->post("/reservasi-saya/{$reservation->id}/ulasan", $data)->assertSessionHas('success');
        $this->post("/reservasi-saya/{$reservation->id}/ulasan", $data)->assertForbidden();
        $this->get('/')->assertDontSee($data['body']);

        $this->put('/admin/ulasan/'.Review::sole()->id, ['is_published' => 1])->assertForbidden();
        $this->actingAs(User::factory()->admin()->create());
        $this->get('/admin/ulasan')->assertOk()->assertSee($data['body']);
        $this->put('/admin/ulasan/'.Review::sole()->id, ['is_published' => 1])->assertSessionHas('success');
        $this->get('/')->assertSee($data['body']);
    }

    public function test_hanya_pemilik_reservasi_selesai_yang_bisa_mengulas(): void
    {
        $user = User::factory()->create();
        $pending = $this->reservation($user, 'confirmed');
        $done = $this->reservation($user, 'completed');
        $data = ['rating' => 5, 'body' => 'Pizzanya luar biasa enak.'];

        $this->actingAs($user)->post("/reservasi-saya/{$pending->id}/ulasan", $data)->assertForbidden();
        $this->post("/reservasi-saya/{$done->id}/ulasan", ['rating' => 9] + $data)->assertSessionHasErrors('rating');
        $this->actingAs(User::factory()->create())->post("/reservasi-saya/{$done->id}/ulasan", $data)->assertNotFound();
        $this->assertDatabaseEmpty('reviews');
    }

    public function test_beranda_tetap_terbuka_sebelum_tabel_ulasan_ada(): void
    {
        Schema::drop('reviews');
        $this->get('/')->assertOk();
    }
}
