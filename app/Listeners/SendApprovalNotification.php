<?php

namespace App\Listeners;

use App\Events\ApprovalNotificationEvent;
use App\Mail\EventSubmissionMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendApprovalNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ApprovalNotificationEvent $event): void
    {
        Mail::to($event->user->email)->queue(new EventSubmissionMail($event->event));
    }
}
