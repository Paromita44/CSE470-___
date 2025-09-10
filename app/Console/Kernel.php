<?php

namespace App\Console;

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
        \App\Console\Commands\BackfillIncidentAI::class,
        \App\Console\Commands\SendWeeklySafetyAlerts::class, // ✅ Register new safety alert command
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Existing example for AI backfill (commented)
        // $schedule->command('ai:backfill-incidents --only-missing')->daily();

        // ✅ New weekly schedule for user safety alert emails
        $schedule->command('alerts:weekly')
            ->weeklyOn(0, '09:00')   // Sunday at 09:00
            ->timezone('Asia/Dhaka');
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
}