<?php

namespace App\Providers;

use App\Mail\ReservationMail;
use App\Models\User;
use App\View\Composers\AdminSidebarComposer;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

// App setup on boot.
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        View::composer('admin.partials.sidebar', AdminSidebarComposer::class);

        // use our own email template for password resets
        ResetPassword::toMailUsing(function (User $user, string $token) {
            $broker = config('auth.defaults.passwords');

            return (new MailMessage)
                ->from(config('mail.from.address'), ReservationMail::SENDER_NAME)
                ->subject('Reset your Casa de Luna password')
                ->view('emails.password-reset', [
                    'user' => $user,
                    'url' => route('password.reset', ['token' => $token, 'email' => $user->getEmailForPasswordReset()]),
                    'minutes' => config("auth.passwords.{$broker}.expire", 60),
                ]);
        });
    }
}
