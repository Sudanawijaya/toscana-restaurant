<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_publik_terbuka_saat_kosong_dan_terisi(): void
    {
        foreach ([1, 2] as $round) {
            foreach (['/', '/menu', '/reservasi', '/masuk', '/daftar', '/lupa-sandi', '/tentang', '/galeri', '/kontak'] as $page) {
                $this->get($page)->assertOk();
            }
            $this->seed(DatabaseSeeder::class);
        }
        $this->get('/menu')->assertSee('Rustic Harvest Pizza');
        $this->get('/tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
        $this->assertDatabaseCount('menu_items', 18);
    }

    public function test_atur_ulang_sandi(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $this->post('/lupa-sandi', ['email' => $user->email])->assertSessionHas('success');
        $this->post('/lupa-sandi', ['email' => 'tidakada@contoh.test'])->assertSessionHas('success');

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $mail = $notification->toMail($user);
            $this->get($mail->actionUrl)->assertOk();
            $this->post('/atur-ulang-sandi', ['token' => $notification->token, 'email' => $user->email,
                'password' => 'sandi-baru-1', 'password_confirmation' => 'sandi-baru-1'])->assertRedirect('/masuk');

            return true;
        });
        $this->assertTrue(Hash::check('sandi-baru-1', $user->fresh()->password));
    }

    public function test_akun_bisa_diperbarui(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/akun')->assertOk();
        $this->put('/akun', ['name' => 'Baru', 'email' => $user->email, 'phone' => '081234567890'])->assertSessionHasNoErrors();
        $this->put('/akun/sandi', ['current_password' => 'salah', 'password' => 'sandi-baru-1', 'password_confirmation' => 'sandi-baru-1'])->assertSessionHasErrors('current_password');
        $this->assertSame('Baru', $user->fresh()->name);
    }
}
