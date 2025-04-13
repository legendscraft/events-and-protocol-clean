<?php

namespace App\Observers;

use App\Mail\EventSubmissionMail;
use App\Models\Event;
use Illuminate\Support\Facades\Mail;

class EventObserver
{
    public function created(Event $event)
    {
        Mail::to(auth()->user()->email)->queue(new EventSubmissionMail($event));
    }
}
