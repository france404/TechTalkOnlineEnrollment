<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginOtpNotification extends Notification
{
    public function __construct(
        public string $otp,
        public int $expiryMinutes = 10,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $name = $notifiable->first_name ?? 'there';

        return (new MailMessage)
            ->subject('Your TechTalk login verification code')
            ->greeting("Hello {$name},")
            ->line('Use this one-time passcode to finish signing in to TechTalk:')
            ->line("**{$this->otp}**")
            ->line("This code expires in {$this->expiryMinutes} minutes.")
            ->line('If you did not try to sign in, you can ignore this email.')
            ->salutation('— TechTalk Security');
    }
}
