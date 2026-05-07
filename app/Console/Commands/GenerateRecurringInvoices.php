<?php

namespace App\Console\Commands;

use App\Mail\UpcomingInvoiceNotification;
use App\Models\Invoice;
use App\Services\GoogleChatService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class GenerateRecurringInvoices extends Command
{
    protected $signature = 'app:generate-recurring-invoices';

    protected $description = 'Send upcoming invoice notifications to clients (3 days and 1 day before invoice date)';

    public function handle(GoogleChatService $googleChat)
    {
        $today = Carbon::today();

        foreach ([3, 1] as $daysAhead) {
            $targetDate = $today->copy()->addDays($daysAhead);

            /** @var \Illuminate\Database\Eloquent\Collection<int, Invoice> $invoices */
            $invoices = Invoice::whereDate('invoice_date', $targetDate)
                ->whereNotIn('status', ['paid'])
                ->whereNotNull('client_id')
                ->get();

            foreach ($invoices as $invoice) {
                $clientEmail = env("INVOICE_NOTIFY_EMAIL", ["anand@chapter247.com", "sourabh@chapter247.com"]);
                // Mail::to($clientEmail)->send(new UpcomingInvoiceNotification($invoice, $daysAhead));
                $googleChat->sendInvoiceReminder($invoice, $daysAhead);
            }
        }

        $this->info('Upcoming invoice notifications sent successfully.');
    }

}
