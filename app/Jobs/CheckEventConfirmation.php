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
use Illuminate\Support\Facades\DB;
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
            ->whereNull('deleted_at')
            ->get();

        foreach ($events as $event) {
            // Get the position of the requester approval level dynamically
            $requesterLevelPosition = DB::table('approval_levels')
                ->where('slug', 'requester-approval')
                ->value('position');

            // Check if all approval levels up to just before the requester level are approved
            $allLevelsApproved = DB::table('approval_workflows')
                ->join('approval_levels', 'approval_workflows.approval_level_id', '=', 'approval_levels.id')
                ->where('approval_workflows.request_ulid', $event->ulid)
                ->where('approval_levels.slug', '!=', 'requester-approval')
                ->where('approval_levels.position', '<', $requesterLevelPosition)  // Dynamically compare levels before requester
                ->where('approval_workflows.approved', 0)  // Check if any level before requester is not approved
                ->doesntExist();  // All levels before requester are approved if this returns true

            if (!$allLevelsApproved) {
                Log::info("Event $event->id is not ready for requester confirmation. Skipping reminder.");
                continue;  // Skip sending the reminder if not all required levels are approved
            }

            // Check if requester approval is the only one pending
            $pendingRequestApproval = DB::table('approval_workflows')
                ->where('request_ulid', $event->ulid)
                ->where('approval_level_id', DB::table('approval_levels')
                    ->where('slug', 'requester-approval')
                    ->value('id'))
                ->where('approved', 0)  // Ensure that only requester's approval is pending
                ->exists();

            if (!$pendingRequestApproval) {
                Log::info("Event $event->id does not have pending requester approval. Skipping reminder.");
                continue;  // Skip sending the reminder if requester approval is not pending
            }

            // Calculate the time elapsed since the event was created
            $timeCreated = Carbon::parse($event->created_at);
            $timeNow = Carbon::now();
            $hoursElapsed = $timeNow->diffInHours($timeCreated);

            // Check if 72 hours have passed and soft delete the event if not confirmed
            if ($hoursElapsed >= 72) {
                Log::info("Deleting event $event->id as it was not confirmed within 72 hours.");
                $event->deleted_at = Carbon::now();  // Soft delete
                $event->save();
                continue;
            }

            // Send reminders based on the time elapsed
            if ($hoursElapsed == 24) {
                $hoursLeft = 72 - $hoursElapsed;
                Log::info("Sending 24-hour reminder for event $event->id.");
                if ($event->user->active == 1) {
                    Mail::to($event->user->email)->queue(new RequesterReminderMail($event, $hoursLeft));
                }
            } elseif ($hoursElapsed == 48) {
                $hoursLeft = 72 - $hoursElapsed;
                Log::info("Sending 48-hour reminder for event $event->id.");
                if ($event->user->active == 1) {
                    Mail::to($event->user->email)->queue(new RequesterReminderMail($event, $hoursLeft));
                }
            } elseif ($hoursElapsed == 68) {
                // At 68 hours, they have 4 hours left
                $hoursLeft = 4;  // Set to 4 for the final reminder
                Log::info("Sending final reminder for event $event->id with $hoursLeft hours remaining.");
                if ($event->user->active == 1) {
                    Mail::to($event->user->email)->queue(new RequesterReminderMail($event, $hoursLeft));
                }
            }
        }
    }
}

