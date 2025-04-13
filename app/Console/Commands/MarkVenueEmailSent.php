<?php

namespace App\Console\Commands;

use App\Models\Event;
use Illuminate\Console\Command;

class MarkVenueEmailSent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'events:mark-venue-email-sent';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark all events as venue email sent';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $updated = Event::where('is_venue_email_sent', false)->update(['is_venue_email_sent' => true]);

        $this->info("$updated event(s) marked as venue email sent.");
    }
}
