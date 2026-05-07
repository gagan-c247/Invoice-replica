<?php

namespace App\Providers;

use App\Models\Invoice;
use App\Services\InvoiceEncryptionService;
use Illuminate\Support\ServiceProvider;
use App\Observers\InvoiceObserver;
use App\Models\Bank;
use App\Models\Client;
use App\Models\Project;
use App\Observers\BankObserver;
use App\Observers\ClientObserver;
use App\Observers\ProjectObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(InvoiceEncryptionService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Invoice::observe(InvoiceObserver::class);
        Bank::observe(BankObserver::class);
        Client::observe(ClientObserver::class);
        Project::observe(ProjectObserver::class);

    }
}
