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
        // Commands\StoreCronJob::class,
        // Commands\TestCron::class,
        Commands\phBatchLiveCorn::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        // $schedule->command('storeCronJob:daily')->everyMinute();
       // $schedule->command('phBatchLiveCorn:corn')->everyMinute();
         $schedule->command('bed:sync-status')->everyMinute();
         // Run once daily at 12:01 AM
        //$schedule->command('bed:sync-status')
            //->dailyAt('00:01');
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
