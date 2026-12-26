<?php

namespace Tests\Feature;

use App\Enums\ReservationStatus;
use App\Models\DiningTable;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    private DiningTable $table;

    protected function setUp(): void
    {
        parent::setUp();
        $this->table = DiningTable::create(['number' => '1', 'capacity' => 4]);
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'date' => today()->addDay()->toDateString(), 'time' => '19:00', 'guests' => 2,
            'dining_table_id' => $this->table->id, 'name' => 'Ayu', 'phone' => '081234567890',
        ], $override);
    }

    public function test_tamu_bisa_memesan_meja(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/reservasi', $this->payload())->assertRedirect('/reservasi-saya');

        $reservation = $user->reservations()->sole();
        $this->assertSame(ReservationStatus::Pending, $reservation->status);
        $this->assertSame('21:00', $reservation->ends_at->format('H:i'));
        $this->get('/reservasi-saya')->assertOk()->assertSee($reservation->code);
    }

    public function test_harus_login_untuk_memesan(): void
    {
        $this->post('/reservasi', $this->payload())->assertRedirect('/masuk');
        $this->assertDatabaseEmpty('reservations');
    }

    public function test_meja_yang_sama_tidak_bisa_dipesan_pada_jam_yang_bertumpuk(): void
    {
        $this->actingAs(User::factory()->create())->post('/reservasi', $this->payload());
        $this->actingAs(User::factory()->create());

        foreach (['17:30', '19:00', '20:00'] as $time) {
            $this->post('/reservasi', $this->payload(['time' => $time]))->assertSessionHasErrors('dining_table_id');
        }
        // Tepat setelah tamu sebelumnya selesai, dan hari lain, tetap boleh.
        $this->post('/reservasi', $this->payload(['time' => '17:00']))->assertSessionHasNoErrors();
        $this->post('/reservasi', $this->payload(['date' => today()->addDays(2)->toDateString()]))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('reservations', 3);
    }

    public function test_meja_terbuka_lagi_setelah_dibatalkan(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/reservasi', $this->payload());
        $this->patch('/reservasi-saya/'.Reservation::sole()->id.'/batal')->assertSessionHas('success');
        $this->post('/reservasi', $this->payload())->assertSessionHasNoErrors();
    }

    public function test_menolak_tamu_melebihi_kursi_waktu_lewat_dan_jam_tutup(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/reservasi', $this->payload(['guests' => 5]))->assertSessionHasErrors('dining_table_id');
        $this->post('/reservasi', $this->payload(['date' => today()->subDay()->toDateString()]))->assertSessionHasErrors('date');
        $this->post('/reservasi', $this->payload(['time' => '23:00']))->assertSessionHasErrors('time');
        $this->travelTo(today()->setTime(20, 0));
        $this->post('/reservasi', $this->payload(['date' => today()->toDateString()]))->assertSessionHasErrors('time');
    }

    public function test_tidak_bisa_membatalkan_reservasi_orang_lain_atau_terlalu_dekat(): void
    {
        $owner = User::factory()->create();
        $this->actingAs($owner)->post('/reservasi', $this->payload());
        $reservation = Reservation::sole();

        $this->actingAs(User::factory()->create())->patch("/reservasi-saya/{$reservation->id}/batal")->assertNotFound();

        $this->travelTo($reservation->starts_at->subHour());
        $this->actingAs($owner)->patch("/reservasi-saya/{$reservation->id}/batal")->assertSessionHas('error');
        $this->assertSame(ReservationStatus::Pending, $reservation->fresh()->status);
    }

    public function test_halaman_ketersediaan_dan_masukan_rusak(): void
    {
        $date = today()->addDay()->toDateString();
        $this->get("/reservasi?date=$date&time=19:00&guests=2")->assertOk()->assertSee('Meja 1');
        $this->get("/reservasi?date=$date&time=19:00&guests=8")->assertOk()->assertSee('Penuh pada jam ini');
        $this->get('/reservasi?date=rusak&time=99&guests=abc')->assertOk();
        $this->get('/reservasi?date[]=1&time[]=2')->assertOk();
    }
}
