<?php

namespace App\Jobs;

use App\Mail\FacilitationReminder;
use App\Mail\RecurringEventEmail;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class RecurringEventReminder implements ShouldQueue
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
            ->where('is_recurring', true)
            ->where('approved', true)
            ->where('start', '>=', Carbon::now())
            ->where('start', '<=', Carbon::now()->addHours(48))
            ->where('is_recurring_notification_sent', false) // Only select events without a sent notification
            ->get();

        if ($events->isNotEmpty()) {
            Log::info('Recurring event reminder started' . $events);
            foreach ($events as $event) {
                $facilitators = $event->eventFacilitators()->get();

                if ($facilitators->isNotEmpty()) {
                    Log::info('Facilitators event reminder started' . $facilitators);

                    foreach ($facilitators as $facilitator) {
                        // Ensure the facilitator is active before sending an email
                        if ($facilitator->active == 1) {
                            // Send to facilitator's email
                            Mail::to($facilitator?->email)->queue(new RecurringEventEmail($event));
                        }

                        // Send email to active facilitator approvers
                        if ($facilitator->facilitatorApprovals()->count() > 0) {
                            $facilitator->facilitatorApprovals()->each(function ($approval) use ($event) {
                                // Ensure the facilitator approver is active before sending the email
                                if ($approval->active == 1) {
                                    Mail::to($approval->email)->queue(new FacilitationReminder($event, $approval));
                                }
                            });
                        }
                    }

                    // Mark this event's notification as sent
                    $event->is_recurring_notification_sent = true;
                    $event->save();
                }
            }
        }
    }
}
