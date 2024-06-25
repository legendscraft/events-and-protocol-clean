<?php

namespace App\Mail;

use App\Models\EventRegisterEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerifyEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $verification;

    public function __construct(EventRegisterEmail $verification)
    {
        $this->verification = $verification;
    }

    public function build()
    {
        return $this->subject('Email Verification')
                    ->markdown('emails.verify-email')
                    ->with([
                        'verificationUrl' => route('verify.email', $this->verification->ulid),
                    ]);
    }
}
