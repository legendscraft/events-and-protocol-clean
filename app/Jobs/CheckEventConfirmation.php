<?php

namespace App\Jobs;

use App\Mail\RequesterReminderMail;
use App\Models\ApprovalLevel;
use App\Models\ApprovalWorkflow;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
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

    public function handle(): void
    {
        $requesterLevelPosition = DB::table('approval_levels')
            ->where('slug', 'requester-approval')
            ->value('position');
        $checkLastApproved = ApprovalLevel::where('position', $requesterLevelPosition - 1)->first();
        Log::info("checkIfLastApproved: " . $checkLastApproved );
        $events = Event::query()
            ->where('approved', false)
            ->whereHas('approvalWorkflows', fn($query) => $query->where('approval_level_id', $checkLastApproved->id)->where('approved', true))
            ->whereNull('deleted_at')
            ->get();

        Log::info('This events, check: ' . $events);

        if ($events != null) {
            foreach ($events as $event) {
                $requesterLevelPosition = DB::table('approval_levels')
                    ->where('slug', 'requester-approval')
                    ->value('position');

                if (!$requesterLevelPosition) {
                    Log::warning("Requester approval level not found. Skipping event processing.");
                    continue;
                }

                $allLevelsApproved = DB::table('approval_workflows')
                    ->join('approval_levels', 'approval_workflows.approval_level_id', '=', 'approval_levels.id')
                    ->where('approval_workflows.request_ulid', $event->ulid)
                    ->where('approval_levels.slug', '!=', 'requester-approval')
                    ->where('approval_levels.position', '<', $requesterLevelPosition)
                    ->where('approval_workflows.approved', 0)
                    ->doesntExist();

                if (!$allLevelsApproved) {
                    Log::info("Event $event->id is not ready for requester confirmation. Skipping reminder.");
                    continue;
                }

                $pendingApprovals = DB::table('approval_workflows')
                    ->join('approval_levels', 'approval_workflows.approval_level_id', '=', 'approval_levels.id')
                    ->where('approval_workflows.request_ulid', $event->ulid)
                    ->where('approval_levels.position', '<', $requesterLevelPosition)
                    ->where(function ($query) {
                        $query->whereNull('approval_workflows.approved')
                            ->orWhere('approval_workflows.approved', 0);
                    })
                    ->get();

                if ($pendingApprovals->count() > 0) {
                    Log::info("Event $event->id still has pending approvals. Skipping reminder.");
                    continue;
                }

//                $requesterApprovalPending = DB::table('approval_workflows')
//                    ->join('approval_levels', 'approval_workflows.approval_level_id', '=', 'approval_levels.id')
//                    ->where('approval_workflows.request_ulid', $event->ulid)
//                    ->where('approval_levels.slug', 'requester-approval')
//                    ->where(function ($query) {
//                        $query->whereNull('approval_workflows.approved')
//                            ->orWhere('approval_workflows.approved', 0);
//                    })
//                    ->exists();
//
//                if (!$requesterApprovalPending) {
//                    Log::info("Event $event->id: Requester's approval is already completed. Skipping reminder.");
//                    continue;
//                }

                if ($event->deleted_at) {
                    Log::info("Skipping event $event->id as it is already soft-deleted.");
                    continue;
                }

                $approvalWorkflow = ApprovalWorkflow::where('approval_level_id', $checkLastApproved?->id)->where('request_ulid', $event->ulid)->first();

                $timeCreated = Carbon::parse($approvalWorkflow->created_at);
                $timeNow = Carbon::now();
                $hoursElapsed = $timeNow->diffInRealHours($timeCreated);

                Log::info("Hours elapsed: " . $hoursElapsed);

                if ($hoursElapsed >= 72) {
                    Log::info("Deleting event $event->id as it was not confirmed within 72 hours.");
                    $event->deleted_at = now();
                    $event->save();
                    continue;
                }

                if (in_array($hoursElapsed, [24, 48, 68])) {
                    $hoursLeft = 72 - $hoursElapsed;
                    Log::info("Sending reminder for event $event->id with $hoursLeft hours remaining.");

                    if ($event->user && $event->user->active == 1) {
                        Mail::to($event->user->email)->queue(new RequesterReminderMail($event, $hoursLeft));
                    } else {
                        Log::warning("Skipping email for Event $event->id: No associated active user.");
                    }
                }
            }
        }
    }
}
