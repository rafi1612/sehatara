<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Email lupa kata sandi dalam bahasa Indonesia, mengarah ke halaman atur ulang SehatKu.
        // Tanpa pengaturan MAIL_* di .env, email dicatat di storage/logs/laravel.log (mode log).
        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $url = route('sandi.atur', ['token' => $token, 'email' => $notifiable->getEmailForPasswordReset()]);

            return (new MailMessage)
                ->subject('Atur ulang kata sandi SehatKu')
                ->greeting('Halo, '.$notifiable->name.'.')
                ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun SehatKu Anda.')
                ->action('Atur kata sandi baru', $url)
                ->line('Tautan ini berlaku 60 menit. Jika Anda tidak meminta ini, abaikan email ini. Kata sandi Anda tidak akan berubah.');
        });
    }
}
