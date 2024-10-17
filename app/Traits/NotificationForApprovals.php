<?php
namespace App\Traits;

use App\Mail\ApprovalNotifications;
use App\Mail\ApprovedMail;
use App\Mail\EventApprover;
use App\Mail\FacilitatorNotification;
use App\Mail\GeneralApprovalNotifications;
use App\Mail\RejectedMail;
use App\Mail\RequesterConfirmation;
use App\Models\ApprovalLevel;
use App\Models\ApprovalWorkflow;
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
        // Fetch the approval workflow
        $workflow = ApprovalWorkflow::where('request_ulid', $event->ulid)->get()->last();

        $approvalLevel = null;
        $nextApprovalLevel = null;

        if ($workflow) {
            // Fetch the current approval level
            $approvalLevel = ApprovalLevel::find($workflow->approval_level_id);

            // Fetch the next approval level
            if ($approvalLevel) {
                $nextApprovalLevel = ApprovalLevel::where('position', $approvalLevel->position + 1)->first();
            }

            // Log for debugging
            Log::info('Workflow trait: ' . json_encode($workflow));
        }

        if (!$workflow || !$approvalLevel) {
            // If no workflow exists or no approval level is found, consider the facilitator as the first approval level
            $approvalLevel = ApprovalLevel::query()->where('position', 1)->first();
            $approvalLevelName = $approvalLevel ? $approvalLevel->level : 'Facilitator Approval';
        } else {
            $approvalLevelName = $approvalLevel->level;
        }

        // Fetch all approval levels that are still pending
        $pendingApprovalLevels = ApprovalLevel::where('position', '>', $approvalLevel->position ?? 0)
            ->orderBy('position', 'asc')
            ->pluck('level')
            ->toArray();

        // Calculate the event duration
        $start = Carbon::parse($event->start);
        $end = Carbon::parse($event->end);
        $duration = $start->diffForHumans($end, true); // Human-readable duration

        return [
            'event_name' => $event->title,
            'approval_level' => $approvalLevelName, //current approval level here
            'pending_approval_levels' => $pendingApprovalLevels, // Pending levels
            'name' => User::find($event->user_id)->other_names . ' ' . User::find($event->user_id)->last_name,
            'url' => route('event-approval', ['ulid' => $event->ulid]),
            'event_details' => [
                'title' => $event->title,
                'start' => $start->format('l, F j, Y g:i A'),
                'end' => $end->format('l, F j, Y g:i A'),
                'duration' => $duration,
                'purpose' => $event->purpose,
                'no_of_attendees' => $event->no_of_attendees,
                'vip_present' => $event->vip_present,
                'venue_name' => Venue::find($event->venue)->name,
            ],
        ];
    }
    // Handle requester confirmation
    protected function sendRequesterConfirmation($event)
    {
        // Fetch the event creator (requester)
        $user = User::find($event->user_id);

        if ($user) {
            // Prepare email data
            $data = $this->prepareEmailData($event, $user);

            // Send confirmation email to the event creator
            Mail::to($user->email)->queue(new RequesterConfirmation($data));

            Log::info("Sent confirmation request to event creator: $user->email");

            // Flash success message
            session()->flash('alert-class', 'alert-success');
            session()->flash('message', 'Confirmation request has been sent to the event creator.');
        } else {
            Log::warning("Event creator not found for event: $event->title");
        }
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
//        Log::info("This part is what I want: " . $users);
//        foreach ($users as $user) {
//            foreach ($this->getAllEventFacilitators($event) as $facilitator) {
//                Log::debug($this->getAllEventFacilitators($event));
//                $data = $this->prepareEmailData($event, $user, $facilitator->id);
//                Mail::to($user->email)->queue(new FacilitatorNotification($data));
//                Log::info("Sent facilitator approval notification to user: $user->email");
//            }
//        }
        foreach ($this->getAllEventFacilitators($event) as $facilitator) {
            // Prepare email data for the facilitator only once
            foreach ($users as $user) {
                $data = $this->prepareEmailData($event, $user, $facilitator->id);
                // Send email to each user without duplicating for the same facilitator
                Mail::to($user->email)->queue(new FacilitatorNotification($data));
                Log::info("Sent facilitator approval notification to user: $user->email");
            }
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
                    Mail::to($facilitator->email)->queue(new GeneralApprovalNotifications($data));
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

//    public function sendApprovalNotification($event, $user)
//    {
//        Mail::to($user->email)->queue(new ApprovedMail($event, $user));
//        Log::info("Approval notification sent to user: {$user->email} for event: {$event->title}");
//    }
//
//    public function sendRejectionNotification($event, $user)
//    {
//        Mail::to($user->email)->queue(new RejectedMail($event, $user));
//        Log::info("Rejection notification sent to user: {$user->email} for event: {$event->title}");
//    }


    protected function getAllEventFacilitators($event)
    {
        return DB::table('facilitators')
            ->join('event_facilitators', 'facilitators.id', '=', 'event_facilitators.facilitator_id')
            ->where('event_facilitators.event_id', $event->id)
//            ->where('facilitators.id', $user->id)
            ->where('event_facilitators.active', 1)
            ->select('facilitators.id','facilitators.name', 'facilitators.description')
            ->get();
    }

    // Helper Method for Preparing Email Data
    protected function prepareEmailData($event, $user, $facilitatorId = null)
    {
        $query =  DB::table('facilitators')
            ->join('event_facilitators', 'facilitators.id', '=', 'event_facilitators.facilitator_id')
            ->where('event_facilitators.event_id', $event->id)
            ->where('event_facilitators.active', 1);

        $facilitator = $query
            ->select('facilitators.name', 'facilitators.description')
            ->first();

        if ($facilitatorId) {
            $facilitator = $query->where('facilitators.id', $facilitatorId)->select('facilitators.name', 'facilitators.description')->first();
        }

        $workflow = ApprovalWorkflow::where('request_ulid', $event->ulid)->get()->last();
        $approvalLevel = null;
        $nextApprovalLevel = null;

        if ($workflow) {
            $approvalLevel = ApprovalLevel::find($workflow->approval_level_id);
            $nextApprovalLevel = ApprovalLevel::where('position', $approvalLevel->position + 1)->first();
            Log::info('Workflow trait: ' . json_encode($workflow));
        }

        if (!$approvalLevel) {
            $nextApprovalLevel = ApprovalLevel::query()->where('position', 1)->first();
            Log::info("No approval level found for workflow ID: " . json_encode($nextApprovalLevel));
        }

        // Calculate the event duration
        $start = Carbon::parse($event->start);
        $end = Carbon::parse($event->end);
        $duration = $start->diffForHumans($end, true); // Human-readable duration like "2 hours 30 minutes"

        return [
            'event_name' => $event->title,
            'name' => ($user->other_names ?? '') . ' ' . ($user->last_name ?? 'Last Name Not Provided'),
            'facilitator_name' => $facilitator ? $facilitator->name : 'Facilitator Not Assigned',
            'facilitator_description' => $facilitator ? $facilitator->description : 'Facilitator Not Assigned',
            'approval_level' => $nextApprovalLevel->level,
            'url' => route('event-approval', ['ulid' => $event->ulid]),
            'event_details' => [
                'title' => $event->title,
                'start' => $start->format('l, F j, Y g:i A'),
                'end' => $end->format('l, F j, Y g:i A'),
                'duration' => $duration,
                'purpose' => $event->purpose,
                'no_of_attendees' => $event->no_of_attendees,
                'vip_present' => $event->vip_present,
                'venue_name' => Venue::find($event->venue)->name,
            ],
        ];
    }
}
