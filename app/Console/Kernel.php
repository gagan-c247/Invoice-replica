<?php

namespace App\Console;

use App\Console\Commands\GenerateRecurringInvoices;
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
        GenerateRecurringInvoices::class
        // Register custom commands here if auto-discovery is disabled
        // \App\Console\Commands\GenerateRecurringInvoices::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Recurring invoice generation
        $schedule->command('invoice:generate-recurring')
                 ->daily(); // change to hourly(), monthly(), etc. if needed
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
