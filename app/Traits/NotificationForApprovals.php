<?php
namespace App\Traits;

use App\Mail\ApprovalNotifications;
use App\Mail\EventApprover;
use App\Mail\FacilitatorNotification;
use App\Models\ApprovalLevel;
use App\Models\EmailChecker;
use App\Models\Facilitator;
use App\Models\User;
use App\Models\Venue;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

trait NotificationForApprovals
{
    public function getData($event): array
    {
        return [
            'event_name' => $event->title,
            'name' => User::find($event->user_id)->other_names . ' ' . User::find($event->user_id)->last_name,
            'url' => route('event-approval', ['ulid' => $event->ulid]),
            'event_details' => [
                'title' => $event->title,
                'start' => Carbon::parse($event->start)->format('l, F j, Y g:i A'),
                'end' => Carbon::parse($event->end)->format('l, F j, Y g:i A'),
                'purpose' => $event->purpose,
                'no_of_attendees' => $event->no_of_attendees,
                'vip_present' => $event->vip_present,
                'venue_name' => Venue::find($event->venue)->name,
            ],
        ];
    }

    // Handles notifications for department-level approvals.
    public function sendNotifications($event, $position = 1): void
    {

        Log::info("Sending notifications for event: $event->title, position: {$position}");

        $approval_level = ApprovalLevel::query()->where('position', $position)->first();

        if (!$approval_level) {
            Log::warning("No approval level found for position: $position");
            return;
        }

        Log::info("Approval level slug: $approval_level->slug");

        if ($approval_level->slug == 'department-approval') {
            $this->sendDepartmentApprovalNotifications($event, $approval_level);
        } elseif ($approval_level->slug == 'facilitator-approval') {
            $this->sendFacilitatorApprovalNotifications($event, $approval_level);
        } else {
            $this->sendGeneralApprovalNotifications($event, $approval_level);
        }
    }
    // Handles notifications for facilitator-level approvals.
    protected function sendDepartmentApprovalNotifications($event, $approval_level)
    {
        $users = User::query()
            ->whereHas('approver', fn($query) => $query->where('department_id', $event->event_department)->where('active', 1))
//            ->whereHas('departments', fn(Builder $query) => $query->where('id', $event->event_department))
            ->get();

        foreach ($users as $user) {
            $data = $this->prepareEmailData($event, $user);
            Mail::to($user->email)->queue(new EventApprover($data));
            Log::info("Sent department approval notification to user: $user->email");
        }

        if ($users->isEmpty()) {
            Log::warning("No users found for department approval level.");
        } else {
            session()->flash('alert-class', 'alert-success');
            session()->flash('message', 'Request for approval has been sent to the department.');
        }
    }
    // Handles notifications for facilitator-level approvals - Individuals.
    protected function sendFacilitatorsApprovalNotifications($event, $approval_level)
    {
        $users = User::query()
            ->whereHas('approvalLevel', fn(Builder $query) => $query->where('approval_levels.id', $approval_level))
            ->whereHas('approver', fn($query) => $query->where('department_id', $event->event_department)->where('active', 1))
            ->get();
        foreach ($users as $user) {
            $data = $this->prepareEmailData($event, $user);
            Mail::to($user->email)->queue(new FacilitatorNotification($data));
            Log::info("Sent facilitator approval notification to user: $user->email");
        }

        if ($users->isEmpty()) {
            Log::warning("No users found for facilitator approval level.");
        } else {
            session()->flash('alert-class', 'alert-success');
            session()->flash('message', 'Request for approval has been sent to the facilitator.');
        }
    }

    // Handles notifications for facilitator-level approvals - All
    protected function sendFacilitatorApprovalNotifications($event)
    {
        $facilitators = $event->eventFacilitators;

        foreach ($facilitators as $facilitator) {
            Log::info('Facilitator: ' . $facilitator);

            if ($facilitator && $facilitator->email) {
                // Prepare email data
                $data = $this->prepareEmailData($event, $facilitator);

                // Check if an email has already been sent to this facilitator for this event
                $emailSent = $facilitator->events()->where('event_id', $event->id)->first()->pivot->is_email_sent;

                if (!$emailSent) {
                    // Send email to facilitator
                    Mail::to($facilitator->email)->queue(new FacilitatorNotification($data));
                    Log::info("Sent facilitator approval notification to:  $facilitator->email");

                    $facilitator->events()->updateExistingPivot($event->id, [
                        'is_email_sent' => 1,
                    ]);

                    // Flash success message
                    session()->flash('alert-class', 'alert-success');
                    session()->flash('message', 'Request for approval has been sent to the facilitator.');
                } else {
                    Log::info("Facilitator approval notification already sent to: {$facilitator->email}");
                }
            } else {
                Log::warning("Facilitator email not found or does not require notification for facilitator ID: {$facilitator->facilitator_id}");
            }
        }

        if ($facilitators->isEmpty()) {
            Log::warning("No facilitators found for event: $event->title");
        }
    }

    protected function sendGeneralApprovalNotifications($event, $approval_level)
    {
        $users = User::query()
            ->whereHas('approvalLevel', fn($query) => $query->where('approval_levels.id', $approval_level))
            ->whereHas('approver', fn($query) => $query->where('department_id', $event->event_department)->where('active', 1))
            ->get();

        foreach ($users as $user) {
            $data = $this->prepareEmailData($event, $user);
            Mail::to($user->email)->queue(new EventApprover($data));
            Log::info("Sent general approval notification to user: $user->email");
        }

        if ($users->isEmpty()) {
            Log::warning("No users found for general approval level.");
        } else {
            session()->flash('alert-class', 'alert-success');
            session()->flash('message', 'Request for approval has been sent.');
        }
    }
    // Helper Method for Preparing Email Data
    protected function prepareEmailData($event, $user)
    {
        return [
            'event_name' => $event->title,
            'name' => $user->other_names . ' ' . $user->last_name,
            'url' => route('event-approval', ['ulid' => $event->ulid]),
            'event_details' => [
                'title' => $event->title,
                'start' => Carbon::parse($event->start)->format('l, F j, Y g:i A'),
                'end' => Carbon::parse($event->end)->format('l, F j, Y g:i A'),
                'purpose' => $event->purpose,
                'no_of_attendees' => $event->no_of_attendees,
                'vip_present' => $event->vip_present,
                'venue_name' => Venue::find($event->venue)->name,
            ],
        ];
    }
}
