<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TemporaryPasswordNotification extends Notification
{
    public function __construct(
        public string $temporaryPassword,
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
            ->subject('Your TechTalk temporary password')
            ->greeting("Hello {$name},")
            ->line('Your TechTalk applicant account has been created. Use the temporary password below to sign in:')
            ->line("**{$this->temporaryPassword}**")
            ->line('For your security, you will be asked to set a new password right after you sign in.')
            ->action('Sign In', route('login'))
            ->line('If you did not create this account, please ignore this email.')
            ->salutation('— TechTalk Admissions');
    }
}
