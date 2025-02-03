<?php

namespace App\Jobs;

use App\Mail\ApprovalNotifications;
use App\Mail\ApprovalReminders;
use App\Models\ApprovalLevel;
use App\Models\Approver;
use App\Models\Event;
use App\Models\User;
use App\Models\Venue;
use App\Traits\NotificationForApprovals;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ApprovalReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    use NotificationForApprovals;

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
        // Send Notifications every 24 hours to remind the approvers to approve the event
        $events = Event::where('approved', false)->get();

        if (!$events->isEmpty()) {
            foreach ($events as $event) {
                $data = $this->getData($event);
                Log::info($event->approvalWorkflows->isEmpty());
                if ($event->approvalWorkflows->isEmpty()) {
                    if ($event->created_at->diffInHours(now()) >= 24) {
                        $approvalLevel = ApprovalLevel::query()->where('position', 1)->first();

                        if ($approvalLevel->slug == 'department-approval') {
                            $users = User::query()
                                ->whereHas('approvalLevel', fn($query) => $query->where('approval_levels.id', $approvalLevel->id))
                                ->whereHas('approver', fn($query) => $query->where('department_id', $event->event_department))
                                ->where('active', 1)
                                ->get();
                            if (!$users->isEmpty()) {
                                Mail::to($users)->queue(new ApprovalReminders($data));
                            }
                        } else if ($approvalLevel->slug == 'facilitator-approval') {
                            $facilitators = $event->facilitators;
                            if (!$facilitators->isEmpty()) {
                                foreach ($facilitators as $facilitator) {
                                    $users = User::query()
                                        ->whereHas('approvalLevel', fn($query) => $query->where('approval_levels.id', $approvalLevel->id))
                                        ->whereHas('approver', fn($query) => $query->where('department_id', $event->event_department))
                                        ->where('active', 1)
                                        ->get();
                                    if (!$users->isEmpty()) {
                                        Mail::to($users)->queue(new ApprovalReminders($data));
                                    }
                                }
                            }
                        } else {
                                if ($approvalLevel->users->isNotEmpty()) {
                                    foreach ($approvalLevel->users as $approver) {
                                        if ($approver->user->active == 1) { // Ensure user is active
                                            Mail::to($approver->user->email)->queue(new ApprovalReminders($data));
                                        }                                    }
                                }
                            }
                        }
                    } else {
                        $lastApproval = $event->approvalWorkflows->last();
                        if ($lastApproval->approved == 1 && $lastApproval->created_at->diffInHours(now()) >= 24) {
                            $nextApprovalLevel = ApprovalLevel::query()->where('position', $lastApproval->approvalLevel->position + 1)->first();
                            if ($nextApprovalLevel->slug == 'department-approval') {
                                $users = User::query()
                                    ->whereHas('approvalLevel', fn($query) => $query->where('approval_level_id', $nextApprovalLevel->id))
                                    ->whereHas('approver', fn($query) => $query->where('department_id', $event->event_department))
                                    ->where('active', 1)
                                    ->get();
                                if (!$users->isEmpty()) {
                                    Mail::to($users)->queue(new ApprovalReminders($data));
                                }
                            } else if ($nextApprovalLevel->slug == 'facilitator-approval') {
                                $facilitators = $event->facilitators;
                                if (!$facilitators->isEmpty()) {
                                    foreach ($facilitators as $facilitator) {
                                        $users = User::query()
                                            ->whereHas('approvalLevel', fn($query) => $query->where('approval_level_id', $nextApprovalLevel->id))
                                            ->whereHas('approver', fn($query) => $query->where('department_id', $event->event_department))
                                            ->where('active', 1)
                                            ->get();
                                        if (!$users->isEmpty()) {
                                            Mail::to($users)->queue(new ApprovalReminders($data));
                                        }
                                    }
                                }
                            } else {
                                if ($nextApprovalLevel->users->isNotEmpty()) {
                                    foreach ($nextApprovalLevel->users as $approver) {
                                        if ($approver->user->active == 1) {
                                            Mail::to($approver->user->email)->queue(new ApprovalReminders($data));
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        else {
            Log::info('No events found');
        }
    }
}
