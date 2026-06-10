<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Prune old cache entries every 6 hours to prevent memory accumulation
        $schedule->command('cache:prune')
            ->everySixHours()
            ->onFailure(function () {
                \Log::warning('Cache pruning failed');
            });

        // Clean up old jobs from the queue every day
        $schedule->command('queue:prune-batches')
            ->daily()
            ->onFailure(function () {
                \Log::warning('Queue batch pruning failed');
            });

        // Optional: Monitor and log memory usage daily
        $schedule->command('app:monitor-memory')
            ->daily()
            ->at('02:00');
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
