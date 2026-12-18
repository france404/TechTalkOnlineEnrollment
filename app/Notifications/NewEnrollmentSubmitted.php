<?php

namespace App\Notifications;

use App\Models\Enrollment;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewEnrollmentSubmitted extends Notification
{
    public function __construct(public Enrollment $enrollment) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'enrollment_id' => $this->enrollment->id,
            'reference_number' => $this->enrollment->reference_number,
            'applicant' => $this->enrollment->user->full_name,
            'program' => $this->enrollment->program->title,
            'type' => $this->enrollment->enrollment_type,
            'title' => 'New Enrollment',
            'icon' => 'file-text',
            'message' => "New enrollment application from {$this->enrollment->user->full_name} ({$this->enrollment->reference_number}).",
            'url' => route('admin.enrollments.show', $this->enrollment, false),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Enrollment Application')
            ->line("{$this->enrollment->user->full_name} submitted application {$this->enrollment->reference_number}.")
            ->action('Review Application', route('admin.enrollments.show', $this->enrollment));
    }
}
