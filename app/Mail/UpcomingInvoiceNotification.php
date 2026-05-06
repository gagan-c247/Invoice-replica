<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UpcomingInvoiceNotification extends Mailable
{
    use Queueable, SerializesModels;

    public Invoice $invoice;
    public int $daysAhead;

    public function __construct(Invoice $invoice, int $daysAhead)
    {
        $this->invoice = $invoice;
        $this->daysAhead = $daysAhead;
    }

    public function envelope(): Envelope
    {
        $snapshot   = $this->invoice->client_snapshot ?? [];
        $clientOrg  = $this->invoice->client?->organization_name
            ?? $snapshot['organization_name']
            ?? $snapshot['name']
            ?? null;

        $projectSnapshot = $this->invoice->project_snapshot ?? [];
        $projectName = $projectSnapshot['project_name'] ?? null;

        $parts = array_filter([$clientOrg, $projectName]);
        $context = $parts ? ' — ' . implode(' / ', $parts) : '';

        $subject = "Invoice #{$this->invoice->invoice_number} is due in {$this->daysAhead} day(s){$context}";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        $snapshot  = $this->invoice->client_snapshot ?? [];
        $clientName = $this->invoice->client?->name
            ?? $snapshot['name']
            ?? 'Valued Client';
        $clientOrg  = $this->invoice->client?->organization_name
            ?? $snapshot['organization_name']
            ?? null;

        $projectSnapshot = $this->invoice->project_snapshot ?? [];
        $projectName = $projectSnapshot['project_name'] ?? null;

        return new Content(
            view: 'emails.upcoming-invoice',
            with: [
                'invoice'     => $this->invoice,
                'daysAhead'   => $this->daysAhead,
                'clientName'  => $clientName,
                'clientOrg'   => $clientOrg,
                'projectName' => $projectName,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
