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
            if ($event->user->active != 1) {
                Log::info("User for event $event->id is inactive. Skipping email.");
                continue;
            }
            Log::info('Email notify this event: ' . $event->is_email_sent);
            // Send notification to the event creator only if requisition exists
            if ($requisitionExists && !$event->is_email_sent) {
                Log::info("Sending notification email to event creator: {$event->user->email}");
                Mail::to($event->user->email)->queue(new \App\Mail\ApprovalNotifications($this->getData($event)));
                $event->is_email_sent = 1;
                $event->save();
            }
            elseif ($requisitionExists) {
                // Trigger facilitator approval notification only after the creator's email is sent
                Log::info("Sending facilitator approval notifications for event $event->id");
                $this->sendFacilitatorApprovalNotifications($event);
            }


            $workflow = ApprovalWorkflow::query()
                ->where('request_ulid', $event->ulid)
                ->orderBy('id', 'desc')
                ->latest()
                ->first();
            Log::info("Last workflow for event $event->id: " . ($workflow ? $workflow->id : 'none'));

//            // Check if the last workflow was declined
//            if ($workflow && $workflow->approved === 0) {
//                Log::info("Event {$event->id} has been declined at level {$workflow->approval_level_id}. No further emails will be sent.");
//                continue; // Skip this event
//            }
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

                continue; // Skip further processing for rejected events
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

                    // Final level check for Requester Approval
                    if ($nextApprovalLevel != null) {
                        // Final level check for Requester Approval
                        if ($nextApprovalLevel->slug === 'requester-approval') {
                            Log::info("Requester approval reached for event $event->id. Checking if email has been sent.");

                            // Check if the requester confirmation email has already been sent
                            $isEmailSent = EmailChecker::query()
                                ->where('approval_level_id', $nextApprovalLevel->id)
                                ->where('event_id', $event->id)
                                ->first();

                            if ($isEmailSent != null && $isEmailSent->is_email_sent) {
                                Log::info("Requester confirmation email already sent for event $event->id. Skipping.");
                                continue; // Skip further processing if email has already been sent
                            }

                            // Send confirmation email to the event creator
                            Log::info("Sending final confirmation request to the event creator for event $event->id");
                            $this->sendRequesterConfirmation($event); // New confirmation email method

                            // Mark the email as sent in the EmailChecker table
                            EmailChecker::query()->create([
                                'approval_level_id' => $nextApprovalLevel->id,
                                'event_id' => $event->id,
                                'is_email_sent' => true
                            ]);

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

                    // Send one notification per approval level, and only send  email if requisition exists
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
            } else {
                $approvalLevel = ApprovalLevel::query()->where('position', 1)->first();
                $approvers = Approver::query()
                    ->where('department_id', $event->event_department)
                    ->where('approval_level_id', $approvalLevel->id)
                    ->where('active', 1)
                    ->get();

                Log::info("Initial approval level: {$approvalLevel->slug}");
                Log::info("Approvers for initial approval level: " . $approvers->pluck('id')->implode(', '));

                $isEmailSent = EmailChecker::query()
                    ->where('approval_level_id', $approvalLevel->id)
                    ->where('event_id', $event->id)
                    ->first();

                if ($isEmailSent != null && $isEmailSent->is_email_sent) {
                    Log::info("Email already sent for event {$event->id} at initial approval level");
                    continue;
                }

                $emailSent = false;

                // Send one notification per approval level, and only send department-level email if requisition exists
                if ($requisitionExists) {
                    if ($approvalLevel->slug == 'facilitator-approval') {
                        Log::info("Sending facilitator approval notifications for event, Check on this: {$event->id}");
                        $this->sendFacilitatorsApprovalNotifications($event, $approvalLevel->id);
                        $emailSent = true;
                    } elseif ($approvalLevel->slug == 'department-approval') {
                        Log::info("Sending department approval notifications for event {$event->id}");
                        $this->sendDepartmentApprovalNotifications($event, $approvalLevel->id);
                        $emailSent = true;
                    } else {
                        Log::info("Sending general approval notifications for event {$event->id}");
                        $this->sendGeneralApprovalNotifications($event, $approvalLevel->id);
                        $emailSent = true;
                    }
                }

                if ($emailSent) {
                    EmailChecker::query()->create([
                        'approval_level_id' => $approvalLevel->id,
                        'event_id' => $event->id,
                        'is_email_sent' => true
                    ]);
                }
            }
        }
    }
    }
