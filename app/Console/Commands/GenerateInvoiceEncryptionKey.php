<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateInvoiceEncryptionKey extends Command
{
    protected $signature = 'invoices:generate-key';

    protected $description = 'Generate a secure 256-bit key for invoice field encryption';

    public function handle(): void
    {
        $key = base64_encode(random_bytes(32));

        $this->line('');
        $this->info('Invoice encryption key generated successfully.');
        $this->line('');
        $this->line('Add the following line to your <comment>.env</comment> file:');
        $this->line('');
        $this->line("  <comment>INVOICE_ENCRYPT_KEY={$key}</comment>");
        $this->line('');
        $this->warn('IMPORTANT: Store this key securely. Losing it means all encrypted invoice data becomes permanently unreadable.');
        $this->line('');
    }
}
