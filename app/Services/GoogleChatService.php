<?php

namespace App\Services;

use App\Models\Invoice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleChatService
{
    private ?string $webhookUrl;

    public function __construct()
    {
        $this->webhookUrl = config('services.google_chat.webhook_url');
    }

    public function sendInvoiceReminder(Invoice $invoice, int $daysAhead): void
    {
        if (empty($this->webhookUrl)) {
            return;
        }

        $snapshot        = $invoice->client_snapshot ?? [];
        $clientName      = $invoice->client?->name ?? $snapshot['name'] ?? 'N/A';
        $clientOrg       = $invoice->client?->organization_name ?? $snapshot['organization_name'] ?? null;
        $projectSnapshot = $invoice->project_snapshot ?? [];
        $projectName     = $projectSnapshot['project_name'] ?? 'N/A';
        $invoiceDate     = $invoice->invoice_date?->format('d M Y') ?? 'N/A';
        $currency        = strtoupper($invoice->currency ?? 'INR');
        $amount          = number_format((float) ($invoice->total_amount ?? 0), 2);
        $dayLabel        = $daysAhead === 1 ? '1 day' : "{$daysAhead} days";
        $payload = [
            'cardsV2' => [[
                'cardId' => 'invoice-reminder-' . $invoice->id,
                'card'   => [
                    'header' => [
                        'title'    => 'Invoice Reminder',
                        'subtitle' => "Due in {$dayLabel}",
                    ],
                    'sections' => [[
                        'widgets' => [
                            [
                                'decoratedText' => [
                                    'topLabel' => 'Invoice Number',
                                    'text'     => "#{$invoice->invoice_number}",
                                ],
                            ],
                            [
                                'decoratedText' => [
                                    'topLabel' => 'Client',
                                    'text'     => $clientName ? " {$clientOrg} ({$clientName})" : $clientOrg,
                                ],
                            ],
                            [
                                'decoratedText' => [
                                    'topLabel' => 'Project',
                                    'text'     => $projectName,
                                ],
                            ],
                            [
                                'decoratedText' => [
                                    'topLabel' => 'Invoice Date',
                                    'text'     => $invoiceDate,
                                ],
                            ],
                            [
                                'decoratedText' => [
                                    'topLabel' => 'Amount',
                                    'text'     => "{$currency} {$amount}",
                                ],
                            ],
                        ],
                    ]],
                ],
            ]],
        ];

        try {
            $response = Http::timeout(10)->post($this->webhookUrl, $payload);

            if (! $response->successful()) {
                Log::warning('Google Chat webhook failed', [
                    'invoice_id' => $invoice->id,
                    'status'     => $response->status(),
                    'body'       => $response->body(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Google Chat webhook error', [
                'invoice_id' => $invoice->id,
                'message'    => $e->getMessage(),
            ]);
        }
    }
}
