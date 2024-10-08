<?php

namespace App\Jobs;

use App\Mail\VenueAllocatedMail;
use App\Models\Event;
use App\Models\Venue;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class VenueAllocationNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {

    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $events  =  Event::query()->where('venue_assigned_email_sent' , true)->get();

        Log::debug('Events: ' . json_encode($events));
        if ($events->isNotEmpty()) {
            foreach ($events as $event) {
                Log::info("Sending venue allocation email for event: {$event->ulid}");

                Mail::to($event->user->email)->queue(new VenueAllocatedMail($event));
                $event->venue_assigned_email_sent = false;
                $event->save();
            }
        }
    }

}
