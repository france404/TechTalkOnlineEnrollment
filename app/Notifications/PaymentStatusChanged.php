<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Payment $payment) {}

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
            'payment_id' => $this->payment->id,
            'payment_reference' => $this->payment->reference_number,
            'enrollment_reference' => $this->payment->enrollment->reference_number,
            'status' => $this->payment->status,
            'title' => 'Payment '.$this->payment->statusLabel(),
            'icon' => 'credit-card',
            'message' => $this->message(),
            'url' => route('applicant.enrollments.show', $this->payment->enrollment, false),
        ];
    }

    public function message(): string
    {
        return match ($this->payment->status) {
            Payment::STATUS_VERIFIED => "Your payment {$this->payment->reference_number} has been verified. Thank you!",
            Payment::STATUS_REJECTED => "Your payment {$this->payment->reference_number} could not be verified. Please review the remarks and resubmit.",
            default => "Payment {$this->payment->reference_number} is now {$this->payment->statusLabel()}.",
        };
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Payment Update — {$this->payment->statusLabel()} ({$this->payment->reference_number})")
            ->greeting("Hello {$notifiable->first_name},")
            ->line($this->message())
            ->when($this->payment->remarks, fn (MailMessage $mail) => $mail->line('Remarks: '.$this->payment->remarks))
            ->action('View My Enrollment', route('applicant.enrollments.show', $this->payment->enrollment))
            ->line('Thank you for choosing TechTalk Training.');
    }
}
