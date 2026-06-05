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
        Commands\CrawlSourcesCommand::class,
        Commands\ProcessNotificationsCommand::class,
        Commands\GenerateImagesCommand::class,
        Commands\DeliverNotificationsCommand::class,
        Commands\CleanupLogsCommand::class,
        Commands\SystemHealthCommand::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Crawl sources every 15 minutes
        $schedule->command('crawl:sources')->everyFifteenMinutes()->withoutOverlapping();

        // Process pending notifications every 5 minutes
        $schedule->command('notifications:process')->everyFiveMinutes()->withoutOverlapping();

        // Generate images every 10 minutes
        $schedule->command('images:generate')->everyTenMinutes()->withoutOverlapping();

        // Deliver notifications every 5 minutes
        $schedule->command('notifications:deliver')->everyFiveMinutes()->withoutOverlapping();

        // Cleanup logs daily at 2 AM
        $schedule->command('logs:cleanup')->dailyAt('02:00');

        // System health check every hour
        $schedule->command('system:health')->hourly();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
