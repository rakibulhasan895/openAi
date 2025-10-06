<?php

namespace App\Notifications;

use Spatie\OneTimePasswords\Notifications\OneTimePasswordNotification;
use Illuminate\Notifications\Messages\MailMessage;

class CustomEmailOtpNotification extends OneTimePasswordNotification
{
    public function toMail($notifiable)
    {
        $otp = $this->oneTimePassword->password;
        $expires = config('one-time-passwords.default_expires_in_minutes');

        return (new MailMessage)
            ->subject('Your one-time verification code')
            ->view('emails.otp', [
                'user' => $notifiable,
                'otp' => $otp,
                'expires' => $expires,
            ]);
    }
}
