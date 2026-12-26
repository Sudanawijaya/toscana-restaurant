<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        // Saat pengembangan, query N+1 dan typo nama kolom langsung ketahuan.
        Model::shouldBeStrict(! $this->app->isProduction());

        Paginator::defaultView('partials.pagination');

        ResetPassword::toMailUsing(fn ($user, string $token) => (new MailMessage)
            ->subject('Atur ulang sandi Toscana')
            ->greeting("Halo {$user->name},")
            ->line('Kami menerima permintaan untuk mengatur ulang sandi akun Anda.')
            ->action('Atur ulang sandi', route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->line('Tautan ini berlaku 60 menit. Abaikan email ini jika Anda tidak memintanya.')
            ->salutation('Toscana Restaurant'));
    }
}
