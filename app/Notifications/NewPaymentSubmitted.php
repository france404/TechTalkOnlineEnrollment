<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewPaymentSubmitted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Payment $payment) {}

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
            'payment_id' => $this->payment->id,
            'payment_reference' => $this->payment->reference_number,
            'enrollment_reference' => $this->payment->enrollment->reference_number,
            'applicant' => $this->payment->enrollment->user->full_name,
            'amount' => $this->payment->amount,
            'message' => "New payment proof submitted by {$this->payment->enrollment->user->full_name} ({$this->payment->reference_number}).",
            'url' => route('admin.payments.show', $this->payment),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Payment for Verification')
            ->line("Payment {$this->payment->reference_number} awaiting verification.")
            ->action('Verify Payment', route('admin.payments.show', $this->payment));
    }
}
