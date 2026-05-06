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
        $schedule->command('app:generate-recurring-invoices')
                 ->dailyAt('10:00')
                 ->timezone('Asia/Kolkata');

        //  * * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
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
