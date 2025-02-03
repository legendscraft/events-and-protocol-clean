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
use Illuminate\Support\Facades\DB;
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
        // Get events where venue_assigned_email_sent is true
        $events = Event::query()->where('venue_assigned_email_sent', true)->get();

        Log::debug('Events: ' . json_encode($events));

        if ($events->isNotEmpty()) {
            foreach ($events as $event) {
                // Check if admin has approved the event
                $adminApproved = DB::table('approval_workflows')
                    ->join('approval_levels', 'approval_workflows.approval_level_id', '=', 'approval_levels.id')
                    ->where('approval_workflows.request_ulid', $event->ulid)
                    ->where('approval_levels.slug', 'admin-approval')
                    ->where('approval_workflows.approved', true)
                    ->exists();  // Check if admin approval exists

                if ($adminApproved) {
                    Log::info("Sending venue allocation email for event: {$event->ulid}");

                    // Check if the user (requester) is active before sending the email
                    if ($event->user->active == 1) {
                        // Send venue allocation email to active user
                        Mail::to($event->user->email)->queue(new VenueAllocatedMail($event));
                    } else {
                        Log::info("User for event {$event->ulid} is not active. Skipping email.");
                    }

                    // Update venue_assigned_email_sent to false
                    $event->venue_assigned_email_sent = false;
                    $event->save();
                } else {
                    Log::info("Admin has not approved event: {$event->ulid}. Skipping email.");
                }
            }
        }
    }
}
