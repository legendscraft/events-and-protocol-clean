<?php

namespace App\Jobs;

use App\Mail\ApprovedMail;
use App\Mail\RejectedMail;
use App\Models\ApprovalLevel;
use App\Models\ApprovalWorkflow;
use App\Models\Approver;
use App\Models\EmailChecker;
use App\Models\Event;
use App\Models\EventRequestApprovalRequisition;
use App\Traits\NotificationForApprovals;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ApprovalNotifications implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    use NotificationForApprovals;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $events = Event::query()->where('approved', false)->get();

        if ($events->isEmpty()) {
            Log::info('No events found that need approval.');
            return;
        }

        foreach ($events as $event) {
            Log::info("Processing event: $event->id");

            // Check if an entry exists in the event_request_approval_requisitions table
            $requisitionExists = EventRequestApprovalRequisition::query()
                ->where('request_ulid', $event->ulid)
                ->exists();
            Log::info("Requisition exists for event $event->id: " . ($requisitionExists ? 'yes' : 'no'));

            // Send notification to the event creator only if requisition exists
            if ($requisitionExists && !$event->is_email_sent) {
                Log::info("Sending notification email to event creator: {$event->user->email}");
                Mail::to($event->user->email)->queue(new \App\Mail\ApprovalNotifications($this->getData($event)));
                $event->is_email_sent = 1;
                $event->save();
            }

            $workflow = ApprovalWorkflow::query()
                ->where('request_ulid', $event->ulid)
                ->orderBy('id', 'desc')
                ->latest()
                ->first();
            Log::info("Last workflow for event $event->id: " . ($workflow ? $workflow->id : 'none'));

            // Check if the workflow has been rejected
            if ($workflow && $workflow->approved === 0) {
                Log::info("Event {$event->id} has been declined at level {$workflow->approval_level_id}. Checking if email has been sent.");

                // Check if rejection email has already been sent
                if (!$workflow->is_email_sent) {
                    Log::info("Sending rejection email for event {$event->id}.");
                    Mail::to($event->user->email)->queue(new RejectedMail($this->getData($event)));

                    // Update the workflow to mark email as sent
                    $workflow->is_email_sent = true;
                    $workflow->save();
                } else {
                    Log::info("Rejection email already sent for event {$event->id}. Skipping.");
                }

                return; // Skip further processing for rejected events
            }

            // Check if the workflow has been approved
            if ($workflow && $workflow->approved === 1) {
                Log::info("Event {$event->id} has been approved at level {$workflow->approval_level_id}. Checking if email has been sent.");

                // Check if approval email has already been sent
                if (!$workflow->is_email_sent) {
                    Log::info("Sending approval email for event {$event->id}.");
                    Mail::to($event->user->email)->queue(new ApprovedMail($this->getData($event)));

                    // Update the workflow to mark email as sent
                    $workflow->is_email_sent = true;
                    $workflow->save();
                } else {
                    Log::info("Approval email already sent for event {$event->id}. Skipping.");
                }
            }

            if ($workflow != null) {
                $approvalLevel = ApprovalLevel::query()->where('id', $workflow->approval_level_id)->first();
                Log::info($approvalLevel);
                $nextApprovalLevel = ApprovalLevel::query()->where('position', $approvalLevel->position + 1)->first();

                if ($nextApprovalLevel != null) {
                    // Final level check for Requester Approval
                    if ($nextApprovalLevel->slug === 'requester-approval') {
                        Log::info("Sending final confirmation request to the event creator for event $event->id");
                        $this->sendRequesterConfirmation($event); // New confirmation email method
                        continue; // Skip further processing for requester approval stage
                    }

                    $approvers = Approver::query()
                        ->where('department_id', $event->event_department)
                        ->where('approval_level_id', $nextApprovalLevel->id)
                        ->where('active', 1)
                        ->get();

                    Log::info("Next approval level: $nextApprovalLevel->slug");
                    Log::info("Approvers for next approval level: " . $approvers->pluck('id')->implode(', '));

                    $isEmailSent = EmailChecker::query()
                        ->where('approval_level_id', $nextApprovalLevel->id)
                        ->where('event_id', $event->id)
                        ->first();

                    if ($isEmailSent != null && $isEmailSent->is_email_sent) {
                        Log::info("Email already sent for event {$event->id} at approval level {$nextApprovalLevel->id}");
                        continue;
                    }

                    $emailSent = false;

                    // Handle notifications for different approval levels
                    if ($nextApprovalLevel->slug == 'facilitator-approval') {
                        Log::info("Sending facilitator approval notifications for event $event->id");
                        $this->sendFacilitatorsApprovalNotifications($event, $nextApprovalLevel->id);
                        $emailSent = true;
                    } elseif ($nextApprovalLevel->slug == 'department-approval') {
                        if ($requisitionExists) {
                            Log::info("Sending department approval notifications for event $event->id");
                            $this->sendDepartmentApprovalNotifications($event, $nextApprovalLevel->id);
                            $emailSent = true;
                        }
                    } else {
                        Log::info("Sending general approval notifications for event $event->id");
                        $this->sendGeneralApprovalNotifications($event, $nextApprovalLevel->id);
                        $emailSent = true;
                    }

                    if ($emailSent) {
                        EmailChecker::query()->create([
                            'approval_level_id' => $nextApprovalLevel->id,
                            'event_id' => $event->id,
                            'is_email_sent' => true
                        ]);
                    }
                }
            }
        }
    }
}
