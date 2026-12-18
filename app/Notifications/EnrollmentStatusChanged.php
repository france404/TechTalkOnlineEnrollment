<?php

namespace App\Notifications;

use App\Models\Enrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EnrollmentStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @param  array<string, mixed>  $context
     */
    public function __construct(
        public Enrollment $enrollment,
        public string $previousStatus,
        public array $context = [],
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Keep the in-app badge up to date even when the queue worker is not running.
     *
     * @return array<string, string>
     */
    public function viaConnections(): array
    {
        $connections = [
            'database' => 'sync',
        ];

        if (app()->environment('local')) {
            $connections['mail'] = 'sync';
        }

        return $connections;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'enrollment_id' => $this->enrollment->id,
            'reference_number' => $this->enrollment->reference_number,
            'program' => $this->enrollment->program->title,
            'previous_status' => $this->previousStatus,
            'new_status' => $this->enrollment->status,
            'title' => 'Enrollment '.$this->enrollment->statusLabel(),
            'icon' => 'file-text',
            'message' => $this->message(),
            'url' => route('applicant.enrollments.show', $this->enrollment, false),
        ];
    }

    public function message(): string
    {
        $status = $this->enrollment->statusLabel();

        return match ($this->enrollment->status) {
            Enrollment::STATUS_APPROVED => "Good news! Your enrollment application {$this->enrollment->reference_number} has been approved.",
            Enrollment::STATUS_REJECTED => "Your enrollment application {$this->enrollment->reference_number} was not approved. Please review the remarks.",
            Enrollment::STATUS_UNDER_REVIEW => "Your enrollment application {$this->enrollment->reference_number} is now under review.",
            Enrollment::STATUS_WAITLISTED => "Your enrollment application {$this->enrollment->reference_number} has been placed on the waitlist.",
            default => "Your enrollment application {$this->enrollment->reference_number} status is now: {$status}.",
        };
    }

    public function toMail(object $notifiable): MailMessage
    {
        $status = $this->enrollment->statusLabel();

        return (new MailMessage)
            ->subject("Enrollment Update — {$status} ({$this->enrollment->reference_number})")
            ->greeting("Hello {$notifiable->first_name},")
            ->line($this->message())
            ->when($this->enrollment->admin_remarks, fn (MailMessage $mail) => $mail->line('Remarks: '.$this->enrollment->admin_remarks))
            ->action('View My Enrollment', route('applicant.enrollments.show', $this->enrollment))
            ->line('Thank you for choosing TechTalk Training.');
    }
}
