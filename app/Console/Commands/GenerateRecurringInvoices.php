<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Illuminate\Console\Command;
use DB;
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
        $today = \Carbon\Carbon::today();

        $invoices = Invoice::where('invoice_type', 'recurring')
            ->whereDate('next_recurring_date', '<=', $today)
            ->get();

        foreach ($invoices as $invoice) {

            DB::transaction(function () use ($invoice, $today) {

                // Clone invoice
                $newInvoice = $invoice->replicate();
                $newInvoice->invoice_number = Invoice::generateInvoiceNumber();
                $newInvoice->invoice_date = $today;
                $newInvoice->invoice_title = now()->format('F Y').' Invoice';
                // Update next recurring date
                $newInvoice->next_recurring_date =  $this->nextDate('monthly', $today);
                $newInvoice->status = 'draft';


                $newInvoice->save();




                // $invoice->save();
            });
        }

        $this->info('Recurring invoices generated successfully.');
    }

    private function nextDate($type, $date)
    {
        return match ($type) {
            'daily' => $date->copy()->addDay(),
            'weekly' => $date->copy()->addWeek(),
            'monthly' => $date->copy()->addMonth(),
            'yearly' => $date->copy()->addYear(),
            default => $date->copy()->addMonth(),
        };
    }

}
