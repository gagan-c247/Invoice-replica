<?php

namespace App\Console\Commands;

use App\Services\InvoiceEncryptionService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class EncryptExistingInvoices extends Command
{
    protected $signature = 'invoices:encrypt-existing
                            {--dry-run : Preview which records would be encrypted without writing}';

    protected $description = 'Encrypt all existing plain-text invoice records in the database';

    private InvoiceEncryptionService $encService;

    /** Fields encrypted as plain strings */
    private array $stringFields = [
        'invoice_title', 'amount_in_words', 'note',
        'discount_note', 'sac_code', 'email_subject', 'email_content',
    ];

    /** Fields encrypted as JSON (stored as text after migration) */
    private array $jsonFields = [
        'bank_snapshot', 'client_snapshot', 'project_snapshot', 'invoice_items',
    ];

    /** Decimal fields (stored as text after migration) */
    private array $decimalFields = [
        'subtotal', 'discount', 'total_amount',
    ];

    public function handle(InvoiceEncryptionService $encService): int
    {
        $this->encService = $encService;
        $isDryRun = $this->option('dry-run');

        if ($isDryRun) {
            $this->warn('DRY RUN — no data will be written.');
        }

        $total = DB::table('invoices')->count();
        $this->info("Found {$total} invoice records to check.");

        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $encrypted = 0;
        $skipped   = 0;

        DB::table('invoices')->orderBy('id')->chunk(200, function ($rows) use (&$encrypted, &$skipped, $isDryRun, $bar) {
            foreach ($rows as $row) {
                // If ref_token already set and encrypted, the record was already processed.
                if (!empty($row->ref_token) && $this->encService->isEncrypted($row->ref_token)) {
                    $skipped++;
                    $bar->advance();
                    continue;
                }

                $invoiceNumber = $row->invoice_number;
                $update = [];

                // Build the hidden reference column.
                $update['ref_token'] = $this->encService->encryptRef($invoiceNumber);

                // Encrypt string fields.
                foreach ($this->stringFields as $field) {
                    $value = $row->{$field} ?? null;
                    if ($value !== null && !$this->encService->isEncrypted($value)) {
                        $update[$field] = $this->encService->encrypt($value, $field, $invoiceNumber);
                    }
                }

                // Encrypt JSON fields (stored as text; plain value may be a JSON string).
                foreach ($this->jsonFields as $field) {
                    $value = $row->{$field} ?? null;
                    if ($value !== null && !$this->encService->isEncrypted($value)) {
                        // Normalise to a JSON string if it isn't already.
                        $json = $this->normaliseJson($value);
                        $update[$field] = $this->encService->encrypt($json, $field, $invoiceNumber);
                    }
                }

                // Encrypt decimal fields (stored as text after migration).
                foreach ($this->decimalFields as $field) {
                    $value = $row->{$field} ?? null;
                    if ($value !== null && !$this->encService->isEncrypted((string) $value)) {
                        $formatted = number_format((float) $value, 2, '.', '');
                        $update[$field] = $this->encService->encrypt($formatted, $field, $invoiceNumber);
                    }
                }

                if (!empty($update) && !$isDryRun) {
                    DB::table('invoices')->where('id', $row->id)->update($update);
                }

                $encrypted++;
                $bar->advance();
            }
        });

        $bar->finish();
        $this->line('');
        $this->line('');

        if ($isDryRun) {
            $this->info("DRY RUN complete — {$encrypted} record(s) would be encrypted, {$skipped} already encrypted.");
        } else {
            $this->info("Done — {$encrypted} record(s) encrypted, {$skipped} already encrypted (skipped).");
        }

        return self::SUCCESS;
    }

    private function normaliseJson(string $value): string
    {
        // If value is already a valid JSON string, return it as-is.
        json_decode($value);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $value;
        }

        // Otherwise encode it (handles edge cases where column stores non-JSON text).
        return json_encode($value);
    }
}
