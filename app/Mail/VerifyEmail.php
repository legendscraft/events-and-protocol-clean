<?php

namespace App\Mail;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use App\Models\EventRegisterEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\SerializesModels;

class VerifyEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $verification;
    public $event;

    public function __construct(EventRegisterEmail $verification, Event $event)
    {
        $this->verification = $verification;
        $this->event = $event;
    }

    public function build()
    {
        return $this->subject('Email Verification')
                    ->markdown('emails.verify-email')
                    ->with([
                        'verificationUrl' => route('verify.email', $this->verification->ulid),
                        'event' => $this->event,
                    ]);
    }
}
