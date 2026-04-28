<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class GenerateRecurringInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-recurring-invoices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today();

        $invoices = Invoice::where('invoice_type', 'recurring')
            ->whereDate('next_recurring_date', '<=', $today)
            ->get();

        foreach ($invoices as $invoice) {

            DB::transaction(function () use ($invoice, $today) {
                $recurrence = is_array($invoice->recurrence) ? $invoice->recurrence : (array) $invoice->recurrence;
                // Initialize cycles_remaining from cycles_total if missing.
                if (!array_key_exists('cycles_remaining', $recurrence) && array_key_exists('cycles_total', $recurrence)) {
                    $recurrence['cycles_remaining'] = (int) ($recurrence['cycles_total'] ?? 0);
                }

                $cyclesRemaining = (int) ($recurrence['cycles_remaining'] ?? 0);

                // If cycles are configured and exhausted, stop recurrence.
                if ($cyclesRemaining <= 0 && array_key_exists('cycles_remaining', $recurrence)) {
                    $invoice->next_recurring_date = null;
                    $invoice->recurrence = $recurrence;
                    $invoice->save();
                    return;
                }

                // Clone invoice as a normal (one-time) invoice
                $newInvoice = $invoice->replicate();
                $newInvoice->invoice_number = Invoice::generateInvoiceNumber($today);
                $newInvoice->invoice_date = $today;
                $newInvoice->invoice_title = now()->format('F Y').' Invoice';
                $newInvoice->invoice_type = 'one-time';
                // Keep interval stored for reporting/filtering (even though it's a generated one-time invoice).
                $newInvoice->interval = $invoice->interval;
                $newInvoice->next_recurring_date = null;
                // Keep recurrence structure consistent across the app.
                $newRecurrence = [
                    'type' => $recurrence['type'] ?? ($invoice->interval ?? null),
                    'interval' => $recurrence['interval'] ?? ($invoice->interval ?? null),
                    'cycles_total' => (int) ($recurrence['cycles_total'] ?? 0),
                    // For reference on generated invoice, keep remaining after this generation.
                    'cycles_remaining' => array_key_exists('cycles_remaining', $recurrence)
                        ? max(0, $cyclesRemaining - 1)
                        : 0,
                ];
                if (!empty($recurrence['day'])) {
                    $newRecurrence['day'] = (string) $recurrence['day'];
                }
                if (!empty($recurrence['week_day'])) {
                    $newRecurrence['week_day'] = $recurrence['week_day'];
                }
                if (!empty($recurrence['month'])) {
                    $newRecurrence['month'] = (int) $recurrence['month'];
                }
                $newInvoice->recurrence = $newRecurrence;
                $newInvoice->status = 'draft';
                $newInvoice->save();

                // Update the parent recurring invoice schedule + cycles remaining
                $next = getNextBillableDate(
                    $invoice->interval,
                    $invoice->next_recurring_date ?? $today,
                    $recurrence
                );

                $invoice->next_recurring_date = $next ? $next->format('Y-m-d') : null;

                if (array_key_exists('cycles_remaining', $recurrence)) {
                    $recurrence['cycles_remaining'] = max(0, $cyclesRemaining - 1);
                    $invoice->recurrence = $recurrence;

                    // If just reached zero, stop recurrence.
                    if ($recurrence['cycles_remaining'] <= 0) {
                        $invoice->next_recurring_date = null;
                    }
                }

                $invoice->save();
            });
        }

        $this->info('Recurring invoices generated successfully.');
    }

}
