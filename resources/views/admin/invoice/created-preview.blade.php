@extends('admin.dashboard.layout', ['title' => 'Invoice saved — preview'])
@section('css')
    <link href="{{ asset('admin/assets/css/invoice.css') }}" rel="stylesheet" type="text/css" />
    <style>
        .invoice-pdf-preview-wrap {
            border: 1px solid #dadce0;
            border-radius: 12px;
            overflow: hidden;
            background: #f1f3f5;
            min-height: calc(72vh - 120px);
        }
        .invoice-pdf-preview-wrap iframe.invoice-pdf-iframe {
            display: block;
            width: 100%;
            min-height: 72vh;
            border: 0;
            background: #fff;
        }
    </style>
@endsection

@section('content')
<main class="body-wrapper">
    <x-admin.breadcrumb :items="[
        ['label' => 'Invoices', 'url' => route('invoices.index'), 'active' => false],
        ['label' => 'Edit Invoice #' . $invoice->invoice_number, 'url' => route('invoices.edit', $invoice->invoice_number), 'active' => false],
        ['label' => 'Preview', 'url' => '#', 'active' => true],
    ]" />

    <div class="page-wrapper">
        <div class="invoice-container card-style p-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                <div>
                    <h1 class="h5 mb-1 fw-semibold" style="color: #21005d;">
                        Invoice #{{ $invoice->invoice_number }}
                    </h1>
                    <p class="small text-muted mb-0">{{ $invoice->invoice_title }}</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('invoices.index') }}"
                       class="btn btn-outline with-icon"
                       style="border-color: #dadce0; color: #4A4459;">
                        <span class="iconify" data-icon="mdi:format-list-bulleted" data-inline="false"></span>
                        Back to list
                    </a>
                    <a href="{{ route('invoices.edit', $invoice->invoice_number) }}"
                       class="btn btn-secondary with-icon">
                        <span class="iconify" data-icon="mdi:pencil-outline" data-inline="false"></span>
                        Edit invoice
                    </a>
                    <a href="{{ route('invoices.pdf', ['id' => $invoice->invoice_number]) }}"
                       class="btn btn-primary with-icon"
                       target="_blank" rel="noopener">
                        <span class="iconify" data-icon="material-symbols:download" data-inline="false"></span>
                        Open PDF in new tab
                    </a>
                </div>
            </div>

            {{-- <p class="small text-muted mb-2">
                Preview uses your browser’s built-in PDF viewer. If it does not appear, use “Open PDF in new tab”.
            </p> --}}

            <div class="invoice-pdf-preview-wrap">
                <iframe
                    class="invoice-pdf-iframe"
                    title="Invoice PDF preview"
                    src="{{ route('invoices.pdf', ['id' => $invoice->invoice_number, 'embedded' => 1]) }}"
                ></iframe>
            </div>
        </div>
    </div>
</main>
@endsection
