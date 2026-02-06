<?php
namespace App\Observers;

use App\Models\Invoice;
use App\Models\ActivityLog;

class InvoiceObserver
{
    /**
     * Invoice created
     */
    public function created(Invoice $invoice)
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'module' => 'invoice',
            'action' => 'created',
            'reference_id' => $invoice->id,
            'description' => 'Invoice created for ' . $invoice->invoice_number,
            'new_data' => $invoice,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Invoice updated
     */
    public function updated(Invoice $invoice)
    {
        $changes = $invoice->getChanges();
        $original = $invoice->getOriginal();

        /* -------------------------
           Handle STATUS change
        --------------------------*/
        if (array_key_exists('status', $changes)) {

            $oldStatus = $original['status'] ?? null;
            $oldStatus = $oldStatus == 'sent' ? 'sent to owner' : $oldStatus;
            $changes['status'] = $changes['status'] == 'sent' ? 'sent to owner' : $changes['status'];

            ActivityLog::create([
                'user_id' => auth()->id(),
                'module' => 'invoice',
                'action' => 'status_changed',
                'reference_id' => $invoice->id,
                'old_data' => ['status' => $oldStatus],
                'new_data' => ['status' => $changes['status']],
                'description' => "Invoice {$invoice->invoice_number} Status changed from {$oldStatus} to {$changes['status']}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            // remove status so normal update log ignores it
            unset($changes['status']);
        }
        // Remove unwanted fields
        unset(
            $changes['updated_at'],
            $changes['status']
        );

        \Log::info(json_encode($changes));

        if (empty($changes)) {
            return;
        }

        // Get only original values for changed fields
        $oldData = array_intersect_key($original, $changes);



        ActivityLog::create([
            'user_id' => auth()->id(),
            'module' => 'invoice',
            'action' => 'updated',
            'reference_id' => $invoice->id,
            'old_data' => $oldData,
            'new_data' => $changes,
            'description' => 'Invoice updated for '.$invoice->invoice_number,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

    }

    /**
     * Invoice deleted
     */
    public function deleted(Invoice $invoice)
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'module' => 'invoice',
            'action' => 'deleted',
            'reference_id' => $invoice->id,
            'description' => 'Invoice deleted for '.$invoice->invoice_number,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
