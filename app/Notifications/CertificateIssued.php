<?php

namespace App\Notifications;

use App\Models\Certificate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

class CertificateIssued extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Certificate $certificate) {}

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
        $this->certificate->loadMissing(['enrollment.program', 'certificateBatch.trainingBatch']);

        return [
            'certificate_id' => $this->certificate->id,
            'certificate_number' => $this->certificate->certificate_number,
            'program' => $this->certificate->enrollment?->program?->title,
            'batch' => $this->certificate->certificateBatch?->trainingBatch?->name,
            'title' => 'Certificate Ready',
            'icon' => 'award',
            'message' => $this->message(),
            'url' => route('applicant.certificates', [], false),
        ];
    }

    public function message(): string
    {
        $program = $this->certificate->enrollment?->program?->title ?? 'your training program';

        return "Your certificate of completion for {$program} is ready. You can download it from your Certificates page.";
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->certificate->loadMissing(['enrollment.program', 'certificateBatch.trainingBatch']);

        $program = $this->certificate->enrollment?->program?->title ?? 'your training program';
        $mail = (new MailMessage)
            ->subject("Your Certificate of Completion — {$program}")
            ->greeting("Hello {$notifiable->first_name},")
            ->line($this->message())
            ->line('Certificate number: '.$this->certificate->certificate_number)
            ->action('View My Certificates', route('applicant.certificates'))
            ->line('Thank you for completing TechTalk Training.');

        if ($this->certificate->file_path && Storage::disk('local')->exists($this->certificate->file_path)) {
            $mail->attachData(
                Storage::disk('local')->get($this->certificate->file_path),
                $this->certificate->downloadFilename(),
                ['mime' => 'image/png']
            );
        }

        return $mail;
    }
}
