<?php
// app/Notifications/EmailVerificationNotification.php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;

class EmailVerificationNotification extends Notification
{
    use Queueable;

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        $setting = \App\Models\Settings::first();
        $appName = $setting ? $setting->app_name : config('app.name');

        return (new MailMessage)
            ->from(config('mail.from.address'), $appName)
            ->subject('Verifikasi Email')
            ->view('emails.template-verify-email', [
                'user' => $notifiable,
                'verificationUrl' => $verificationUrl,
                'appName' => $appName,
                'appUrl' => config('app.url')
            ]);
    }

    protected function verificationUrl($notifiable)
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(Config::get('auth.verification.expire', 30)),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
    }
}
