<?php

namespace App\Console;

use App\Console\Commands\MarkEventEmailsAsSent;
use App\Jobs\ApprovalNotifications;
use App\Jobs\ApprovalReminderJob;
use App\Jobs\CheckEventConfirmation;
use App\Jobs\RecurringEventReminder;
use App\Jobs\SendApprovalRequestMail;
use App\Jobs\SendEventSubmissionMail;
use App\Jobs\VenueAllocationNotification;
use App\Mail\RecurringEventEmail;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        MarkEventEmailsAsSent::class,
    ];

    /**
     * Define the application's command schedule.
     *rec
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
//         $schedule->command('inspire')->hourly();
//        $schedule->job(new ApprovalReminderJob)->daily();
//        $schedule->job(new ApprovalNotifications)->everyMinute();
//        $schedule->job(new VenueAllocationNotification)->everyMinute();
//        $schedule->job(new CheckEventConfirmation)->daily();
//        $schedule->job(new RecurringEventReminder)-
          $schedule->job(new SendEventSubmissionMail())->everyMinute();
          $schedule->job(new SendApprovalRequestMail())->everyMinute();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        // other middlewares
    ];
}
