<?php

namespace App\Console\Commands;

use App\Models\Event;
use Illuminate\Console\Command;

class MarkEventEmailsAsSent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'events:mark-event-emails-as-sent';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark all events as email sent';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $affected = Event::where('is_email_sent', 0)->update(['is_email_sent' => 1]);
        $this->info("Marked $affected events as email sent.");
    }
}
