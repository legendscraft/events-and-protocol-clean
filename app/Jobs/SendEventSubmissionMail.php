<?php

namespace App\Jobs;

use App\Mail\EventSubmissionMail;
use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendEventSubmissionMail implements ShouldQueue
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
        // Fetch parent events that need email sending
        $events = Event::query()
            ->where('approved', true)
            ->where('is_email_sent', false)
            ->whereDate('end', '>=', now())
            ->whereNull('parent_id')
            ->get();

        Log::debug('Events eligible for email: ' . json_encode($events));

        foreach ($events as $event) {
            // Skip if user is inactive or missing
            if (!$event->user || $event->user->active != 1) {
                Log::info("Skipping email for inactive or missing user for event: {$event->ulid}");
                continue;
            }

            // Send email to parent event user
            Log::info("Sending email for parent event: {$event->ulid}");
            Mail::to($event->user->email)->queue(new EventSubmissionMail($event));

            // Mark the parent event as email sent
            $event->is_email_sent = true;
            $event->save();

            // Mark all related child events as sent
            $event->children()->update(['is_email_sent' => true]);
        }
    }
}
