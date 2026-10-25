<?php

namespace App\Providers;

use App\Models\setting;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        try {
            if (Schema::hasTable('settings')) {
                View::composer('*', function ($view) {
                    $setting = setting::first();
                    $view->with('setting', $setting);
                });
            }
        } catch (\Throwable $e) {
            // Safe fallback during testing or before database migration
        }

        // Custom Formal Email Notification for Reset Password
        ResetPassword::toMailUsing(function ($notifiable, $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            $namaDesa = 'Bumdes Marindal 2';
            try {
                if (Schema::hasTable('settings')) {
                    $namaDesa = setting::first()?->nama_desa ?? 'Bumdes Marindal 2';
                }
            } catch (\Throwable $e) {}

            return (new MailMessage)
                ->subject("[$namaDesa] Instruksi Pengaturan Ulang Kata Sandi Akun")
                ->greeting("Yth. " . ($notifiable->name ?? 'Pengguna Portal') . ",")
                ->line("Kami menerima permintaan untuk mengatur ulang (reset) kata sandi akun Anda pada **Portal Resmi $namaDesa**.")
                ->line("Silakan klik tombol di bawah ini untuk membuat kata sandi baru akun Anda:")
                ->action('Reset Kata Sandi Akun', $url)
                ->line("Tautan pemulihan ini hanya berlaku selama **60 menit** demi menjaga keamanan akun Anda.")
                ->line("Jika Anda tidak merasa melakukan permintaan ini, silakan abaikan email ini. Kata sandi Anda akan tetap aman dan tidak akan mengalami perubahan.")
                ->salutation("Hormat kami,\n\n**Pengelola Portal $namaDesa**");
        });

        // Custom, logo-free email notification for email verification.
        VerifyEmail::toMailUsing(function ($notifiable, $url) {
            $namaDesa = 'BumDes Marindal 2';
            try {
                if (Schema::hasTable('settings')) {
                    $namaDesa = setting::first()?->nama_desa ?: $namaDesa;
                }
            } catch (\Throwable $e) {}

            return (new MailMessage)
                ->from(config('mail.from.address'), $namaDesa)
                ->subject("Verifikasi Email — $namaDesa")
                ->view('emails.verify-email', [
                    'namaDesa' => $namaDesa,
                    'namaPenerima' => $notifiable->name ?? 'Pengguna Portal',
                    'url' => $url,
                ])
                ->text('emails.verify-email-text', [
                    'namaDesa' => $namaDesa,
                    'namaPenerima' => $notifiable->name ?? 'Pengguna Portal',
                    'url' => $url,
                ]);
        });
    }
}
