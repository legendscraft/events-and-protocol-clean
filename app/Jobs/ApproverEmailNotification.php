<?php

namespace App\Jobs;

use App\Models\ApprovalLevel;
use App\Models\Event;
use App\Traits\NotificationForApprovals;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ApproverEmailNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    use NotificationForApprovals;

    /**
     * Create a new job instance.
     */

    public $ulid;
    public $approval_level_id;
    public function __construct($ulid, $approval_level_id)
    {
        $this->ulid = $ulid;
        $this->approval_level_id = $approval_level_id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $approval = ApprovalLevel::query()->where('id', $this->approval_level_id)->first();
        $position = $approval->position;

        $nextLevel =  ApprovalLevel::query()->where('position', $position + 1)->first();

        if ($nextLevel != null) {
            if ($nextLevel->slug == 'facilitator-approval') {
                $this->sendFacilitatorsApprovalNotifications(Event::query()->where('ulid', $this->ulid)->first(), $this->approval_level_id);
            } elseif ($nextLevel->slug == 'department-approval') {
                $this->sendDepartmentApprovalNotifications(Event::query()->where('ulid', $this->ulid)->first(), $this->approval_level_id);
            } else {
                $this->sendGeneralApprovalNotifications(Event::query()->where('ulid', $this->ulid)->first(), $this->approval_level_id);
            }
        }
    }
}
