<?php

namespace App\Console\Commands;

use App\Mail\UpcomingInvoiceNotification;
use App\Models\Invoice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class GenerateRecurringInvoices extends Command
{
    protected $signature = 'app:generate-recurring-invoices';

    protected $description = 'Send upcoming invoice notifications to clients (3 days and 1 day before invoice date)';

    public function handle()
    {
        $today = Carbon::today();

        foreach ([3, 1] as $daysAhead) {
            $targetDate = $today->copy()->addDays($daysAhead);

            $invoices = Invoice::whereDate('invoice_date', $targetDate)
                ->whereNotIn('status', ['paid'])
                ->whereNotNull('client_id')
                ->get();

            foreach ($invoices as $invoice) {
                // $clientEmail = $this->resolveClientEmail($invoice);

                // if (!$clientEmail) {
                //     $this->warn("No email found for invoice #{$invoice->invoice_number} (client_id: {$invoice->client_id}). Skipping.");
                //     continue;
                // }

                $clientEmail = env("INVOICE_NOTIFY_EMAIL",["gagan.s@chapter247.com"]);
                // dd($clientEmail);
                Mail::to($clientEmail)->send(new UpcomingInvoiceNotification($invoice, $daysAhead));

                // $this->info("Notified {$clientEmail} about invoice #{$invoice->invoice_number} ({$daysAhead} day(s) before).");
            }
        }

        $this->info('Upcoming invoice notifications sent successfully.');
    }

    private function resolveClientEmail(Invoice $invoice): ?string
    {
        // Prefer live client email; fall back to snapshot in case client was soft-deleted.
        if ($invoice->client) {
            return $invoice->client->email ?: null;
        }

        $snapshot = $invoice->client_snapshot;

        return $snapshot['email'] ?? null;
    }
}
