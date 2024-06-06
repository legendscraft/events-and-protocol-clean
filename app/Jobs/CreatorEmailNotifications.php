<?php

namespace App\Jobs;

use App\Mail\ApprovalNotifications;
use App\Traits\NotificationForApprovals;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class CreatorEmailNotifications implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    use NotificationForApprovals;

    public  $event;
    public  $creator;
    public  $data;

    /**
     * Create a new job instance.
     */
    public function __construct($event, $creator, $data)
    {
        $this->creator = $creator;
        $this->event = $event;
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->sendNotifications($this->event);
        Mail::to($this->creator->email)->queue(new ApprovalNotifications($this->data));
    }
}
