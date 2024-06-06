<?php

namespace App\Jobs;

use App\Models\ApprovalLevel;
use App\Models\Approver;
use App\Models\EmailChecker;
use App\Models\Event;
use App\Traits\NotificationForApprovals;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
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
//        $event = Event::query()->where('ulid', $this->ulid)->first();
        $events = Event::query()->where('approved', false)->get();

        if ($events->isEmpty()) {
            return;
        } else {
            foreach ($events as $event) {
                // Send notification to the event creator

                if (!$event->is_email_sent) {
                    Mail::to($event->user->email)->queue(new \App\Mail\ApprovalNotifications($this->getData($event)));
                    $event->is_email_sent = 1;
                    $event->save();
                }

                $workflow = $event->approvalWorkflows->last();
                if ($workflow != null) {
                    $approvalLevel = ApprovalLevel::query()->where('id', $workflow->approval_level_id)->first();
                    $nextApprovalLevel = ApprovalLevel::query()->where('position', $approvalLevel->position + 1)->first();

                    if ($nextApprovalLevel != null) {
                        $approvers = Approver::query()
                            ->where('department_id', $event->event_department)
                            ->where('approval_level_id', $nextApprovalLevel->id)
                            ->where('active', 1)
                            ->get();

                        $isEmailSent = EmailChecker::query()
                            ->where('approval_level_id', $nextApprovalLevel->id)
                            ->where('event_id', $event->id)
                            ->first();
                        if ($isEmailSent!=null) {
                            if($isEmailSent->is_email_sent) {
                                return;
                            }
                        }

                        foreach ($approvers as $approver) {
                            if ($nextApprovalLevel->slug == 'facilitator-approval') {
                                $this->sendFacilitatorsApprovalNotifications($event, $nextApprovalLevel->id);
                            } elseif ($nextApprovalLevel->slug == 'department-approval') {
                                $this->sendDepartmentApprovalNotifications($event, $nextApprovalLevel->id);
                            } else {
                                $this->sendGeneralApprovalNotifications($event, $nextApprovalLevel->id);
                            }
                        }

                        EmailChecker::query()->create([
                            'approval_level_id' => $nextApprovalLevel->id,
                            'event_id' => $event->id,
                            'is_email_sent' => true
                        ]);
                    }
                } else {
                    $approvalLevel = ApprovalLevel::query()->where('position', 1)->first();
                    $approvers = Approver::query()
                        ->where('department_id', $event->event_department)
                        ->where('approval_level_id', $approvalLevel->id)
                        ->where('active', 1)
                        ->get();

                    $isEmailSent = EmailChecker::query()
                        ->where('approval_level_id', $approvalLevel->id)
                        ->where('event_id', $event->id)
                        ->first();

                    if ($isEmailSent!=null) {
                            if($isEmailSent->is_email_sent) {
                                return;
                            }
                        }

                    foreach ($approvers as $approver) {
                        if ($approvalLevel->slug == 'facilitator-approval') {
                            $this->sendFacilitatorsApprovalNotifications($event, $approvalLevel->id);
                        } elseif ($approvalLevel->slug == 'department-approval') {
                            $this->sendDepartmentApprovalNotifications($event, $approvalLevel->id);
                        } else {
                            $this->sendGeneralApprovalNotifications($event, $approvalLevel->id);
                        }
                    }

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
