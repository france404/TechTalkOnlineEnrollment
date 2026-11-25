<?php

namespace App\Listeners;

use App\Services\EmailOutbox;
use Illuminate\Mail\Events\MessageSending;

class CaptureOutboundMail
{
    public function __construct(private EmailOutbox $outbox) {}

    public function handle(MessageSending $event): void
    {
        $this->outbox->capture($event->message);
    }
}
