<?php

namespace App\Jobs;

use App\Mail\EventApprovalMail;
use App\Mail\EventApprover;
use App\Models\ApprovalWorkflow;
use App\Models\Event;
use App\Models\User;
use App\Models\Venue;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendApprovalRequestMail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $events = Event::query()
            ->where('approved', false)
            ->whereDate('end', '>=', now())
            ->where('is_venue_email_sent', false)
            ->get();

        foreach ($events as $event) {
            $start = Carbon::parse($event->start);
            $end = Carbon::parse($event->end);
            $duration = $start->diffForHumans($end, true); // Human-readable duration

            $venue = $event->venues;
            $users = $venue->venueApprovals()->where('users.active', true)->get();

            if ($users->isNotEmpty()) {
                foreach ($users as $user) {
                    $data = [
                        'name' => $user->other_names,
                        'event_name' => $event->title,
                        'url' => route('home'),
                        'event_details' => [
                            'title' => $event->title,
                            'start' => $start->format('l, F j, Y g:i A'),
                            'end' => $end->format('l, F j, Y g:i A'),
                            'duration' => $duration,
                            'purpose' => $event->purpose,
                            'no_of_attendees' => $event->no_of_attendees,
                            'vip_present' => $event->vip_present,
                            'venue_name' => Venue::find($event->venue)->name,
                        ]
                    ];
                    Log::info("Sending approval email to: {$user->email} for event ID {$event->id}");
                    Mail::to($user->email)->queue(new EventApprover($data));
                }

                $event->is_venue_email_sent = true;
                $event->save();
            }
        }
    }
}
