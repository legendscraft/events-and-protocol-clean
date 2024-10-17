<?php

namespace App\Jobs;

use App\Mail\RequesterReminderMail;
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

class CheckEventConfirmation implements ShouldQueue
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
        // Get events where approval is still pending from requester
        $events = Event::query()
            ->where('approved', false)
            ->whereNull('deleted_at')->get();

        foreach ($events as $event) {
            $timeCreated = Carbon::parse($event->created_at);
            $timeNow = Carbon::now();
            $hoursElapsed = $timeNow->diffInHours($timeCreated);

            // Check if 72 hours have passed and soft delete the event if not confirmed
            if ($hoursElapsed >= 72) {
                Log::info("Deleting event $event->id as it was not confirmed within 72 hours.");
                $event->deleted_at = Carbon::now(); // Soft delete
                $event->save();
                continue;
            }

            // Send reminders based on the time elapsed
            if ($hoursElapsed == 24) {
                $hoursLeft = 72 - $hoursElapsed;
                Log::info("Sending 24-hour reminder for event $event->id.");
                Mail::to($event->user->email)->queue(new RequesterReminderMail($event, $hoursLeft));
            } elseif ($hoursElapsed == 48) {
                $hoursLeft = 72 - $hoursElapsed;
                Log::info("Sending 48-hour reminder for event $event->id.");
                Mail::to($event->user->email)->queue(new RequesterReminderMail($event, $hoursLeft));
            } elseif ($hoursElapsed >= 68) {
                // At 68 hours, they have 4 hours left
                $hoursLeft = 4;     // Set to 4 for the final reminder
                Log::info("Sending final reminder for event $event->id with $hoursLeft hours remaining.");
                Mail::to($event->user->email)->queue(new RequesterReminderMail($event, $hoursLeft));
            }
        }
    }
}
