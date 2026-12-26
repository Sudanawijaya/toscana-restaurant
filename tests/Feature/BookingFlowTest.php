<?php

namespace Tests\Feature;

use App\Models\DiningTable;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    private function query(array $extra = []): string
    {
        return '/reservasi?'.http_build_query($extra + ['date' => today()->addDay()->toDateString(), 'time' => '19:00', 'guests' => 2]);
    }

    public function test_daftar_cukup_nama_email_sandi_dan_kembali_ke_meja_yang_dipilih(): void
    {
        DiningTable::create(['number' => '1', 'capacity' => 2]);
        $big = DiningTable::create(['number' => '2', 'capacity' => 6]);

        $this->get($this->query(['dining_table_id' => $big->id, 'lanjut' => 'daftar']))->assertRedirect('/daftar');
        $back = $this->post('/daftar', ['name' => 'Ayu', 'email' => 'Ayu.Lestari@contoh.test', 'password' => 'sandi-panjang'])
            ->assertSessionHasNoErrors()->assertRedirect()->headers->get('Location');

        $this->assertStringNotContainsString('lanjut', $back);
        $this->get($back)->assertOk()->assertViewHas('picked', $big->id);
        $this->assertDatabaseHas('users', ['username' => 'ayulestari']);
    }

    public function test_nama_pengguna_otomatis_tidak_pernah_bentrok(): void
    {
        foreach (['a', 'b'] as $domain) {
            $this->post('/daftar', ['name' => 'Ayu', 'email' => "ayu@$domain.test", 'password' => 'sandi-panjang'])->assertSessionHasNoErrors();
            $this->post('/keluar');
        }
        $this->assertEqualsCanonicalizing(['ayu', 'ayu2'], User::pluck('username')->all());
    }

    public function test_meja_terkecil_yang_cukup_dipilihkan_dan_jam_lain_ditawarkan_saat_penuh(): void
    {
        DiningTable::create(['number' => '1', 'capacity' => 6]);
        $small = DiningTable::create(['number' => '2', 'capacity' => 2]);
        $this->get($this->query())->assertViewHas('picked', $small->id);

        $this->actingAs(User::factory()->create());
        foreach (DiningTable::pluck('id') as $id) {
            $this->post('/reservasi', ['date' => today()->addDay()->toDateString(), 'time' => '19:00', 'guests' => 2,
                'dining_table_id' => $id, 'name' => 'Ayu', 'phone' => '081234567890'])->assertSessionHasNoErrors();
        }

        $slots = $this->get($this->query())->assertOk()->assertSee('Penuh pada jam ini')->viewData('alternatives');
        $this->assertContains('17:00', $slots);
        $this->assertNotContains('18:00', $slots);
    }
}
