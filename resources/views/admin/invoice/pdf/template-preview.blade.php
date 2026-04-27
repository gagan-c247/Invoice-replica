@extends('admin.dashboard.layout', ['title' => isset($invoice) ? 'Edit Invoice' : 'Generate Invoice'])
@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap');
    .invoice-container {
        max-width: 860px;
        margin: 30px auto;
        padding: 48px 52px;
        font-family: 'Outfit', sans-serif;
        font-size: 13px;
        color: #222;
        background: #fff;
        box-shadow: 0 2px 18px rgba(0,0,0,0.10);
        border-radius: 4px;
    }

    /* ---- Header ---- */
    .inv-header-table { width:100%; border-collapse:collapse; }
    .inv-header-table td { border:none; padding:0; vertical-align:top; }
    .inv-company-info { font-size:11.5px; line-height:1.85; text-align:right; margin-top:8px; }
    .inv-company-info a { color:#4F378B; text-decoration:none; }
    .inv-logo { max-height:58px; max-width:110px; }

    /* ---- Title ---- */
    .inv-title {
        text-align: center;
        font-size: 20px;
        font-weight: bold;
        text-decoration: underline;
        margin: 22px 0 18px 0;
        color: #111;
    }

    /* ---- Info section ---- */
    .inv-info-table { width:100%; border-collapse:collapse; }
    .inv-info-table td { border:none; padding:3px 0; vertical-align:top; line-height:1.85; font-size:13px; }

    /* ---- Items table ---- */
    .inv-items-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 22px;
        border: 1px solid #333;
    }
    .inv-items-table th {
        background: #1c1c1c;
        color: #fff;
        font-weight: bold;
        padding: 10px 12px;
        border: 1px solid #444;
    }
    .inv-items-table td {
        padding: 10px 12px;
        border: 1px solid #ccc;
        vertical-align: middle;
    }
    .inv-items-table .no-border-td { border: none !important; }
    .inv-item-desc { word-wrap: break-word; white-space: normal; }
    .inv-total-label-td {
        text-align: right;
        font-weight: bold;
        border: 1px solid #ccc !important;
    }
    .inv-total-value-td {
        text-align: right;
        font-weight: bold;
        border: 1px solid #ccc !important;
    }

    /* ---- Amount in words ---- */
    .inv-amount-words { margin-top: 14px; font-size: 13px; line-height: 1.7; }

    /* ---- Dashed separator ---- */
    .inv-dashed-line {
        border: none;
        border-top: 1px dashed #888;
        margin: 14px 0;
    }

    /* ---- Bank details ---- */
    .inv-bank-section { line-height: 1.95; font-size: 13px; margin-top: 4px; }

    /* ---- Footer ---- */
    .inv-footer { text-align: center; font-size: 12px; margin-top: 10px; }
    .inv-footer a { color: #4F378B; text-decoration: none; }
</style>

<main class="body-wrapper">
    <x-admin.breadcrumb :items="[
        ['label' => 'Invoices', 'url' => route('invoices.index'), 'active' => false],
        ['label' => 'Update Invoice', 'url' => route('invoices.edit', $invoice->invoice_number), 'active' => false],
        ['label' => 'Preview Invoice', 'url' => '#', 'active' => true],
    ]" />

    <div class="invoice-container">

        {{-- ============================= --}}
        {{-- HEADER: Logo + Company Info  --}}
        {{-- ============================= --}}
        <table class="inv-header-table">
            <tr>
                <td width="58%"></td>
                <td width="42%" style="text-align:right; vertical-align:top;">
                    <img src="{{ $company['logo'] }}" class="inv-logo">
                    <div class="inv-company-info">
                        Email ID: <a href="mailto:{{ $company['email'] ?? '' }}">{{ $company['email'] ?? '' }}</a><br>
                        <a href="{{ 'https://'.$company['url'] ?? '#' }}">{{ $company['url'] ?? '' }}</a>
                    </div>
                </td>
            </tr>
        </table>

        {{-- ============================= --}}
        {{-- INVOICE TITLE               --}}
        {{-- ============================= --}}
        <div class="inv-title">{{ $invoice->invoice_title }}</div>

        {{-- ============================= --}}
        {{-- INFO SECTION: Two-column     --}}
        {{-- ============================= --}}
        <table class="inv-info-table">
            <tr>
                <td width="58%">
                    Date: {{ $invoice->invoice_date->format('d.m.Y') }}<br>
                    Invoice to {{ $invoice->client_snapshot['organization_name'] ?? 'N/A' }}<br>
                    {!! isset($invoice->client_snapshot['address']) && !empty($invoice->client_snapshot['address'])
                        ? 'Address: '.$invoice->client_snapshot['address'].'<br>'
                        : '' !!}
                    {!! isset($invoice->client_snapshot['email']) && !empty($invoice->client_snapshot['email'])
                        ? 'Email: '.$invoice->client_snapshot['email'].'<br>'
                        : '' !!}
                    {!! isset($invoice->client_snapshot['phone']) && !empty($invoice->client_snapshot['phone'])
                        ? 'Phone: '.$invoice->client_snapshot['phone'].'<br>'
                        : '' !!}
                </td>
                <td width="42%" style="vertical-align:top;">
                    SAC Code: {{ $invoice->sac_code ?? 'N/A' }}<br>
                    Business#: {{ $company['gst_number'] ?? 'N/A' }}<br>
                    Invoice #: {{ $invoice->invoice_number }}
                </td>
            </tr>
        </table>

        {{-- ============================= --}}
        {{-- LINE ITEMS TABLE             --}}
        {{-- ============================= --}}
        <table class="inv-items-table">
            <thead>
                <tr>
                    <th width="10%" style="text-align:center;">S.NO</th>
                    <th width="65%" style="text-align:center;">Description</th>
                    <th width="25%" style="text-align:right;">Amount (USD)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->invoice_items as $item)
                    <tr>
                        <td style="text-align:center;">{{ $loop->iteration }}</td>
                        <td class="inv-item-desc">{!! $item['description'] !!}</td>
                        <td style="text-align:right;">${{ number_format($item['amount'], 2) }}</td>
                    </tr>
                @endforeach

                {{-- Subtotal + Discount rows when discount applies --}}
                @if($invoice->discount > 0)
                <tr>
                    <td class="no-border-td"></td>
                    <td class="inv-total-label-td">Subtotal</td>
                    <td class="inv-total-value-td" style="font-weight:normal;">
                        ${{ number_format($invoice->subtotal, 2) }}
                    </td>
                </tr>
                <tr>
                    <td class="no-border-td"></td>
                    <td class="inv-total-label-td">Discount</td>
                    <td class="inv-total-value-td" style="font-weight:normal; color:#c0392b;">
                        -${{ number_format($invoice->discount, 2) }}
                    </td>
                </tr>
                @endif

                {{-- Total row --}}
                <tr>
                    <td class="no-border-td"></td>
                    <td class="inv-total-label-td">The total amount</td>
                    <td class="inv-total-value-td">${{ number_format($invoice->total_amount, 2) }}</td>
                </tr>
            </tbody>
        </table>

        {{-- ============================= --}}
        {{-- AMOUNT IN WORDS             --}}
        {{-- ============================= --}}
        <div class="inv-amount-words">
            The total amount in words:
            <b>{{ $invoice->amount_in_words ?? '' }}{!! str_contains($invoice->amount_in_words ?? '', 'excluding transaction charges') ? '' : ' (excluding transaction charges)' !!}</b>
        </div>

        {{-- ============================= --}}
        {{-- DASHED LINE                  --}}
        {{-- ============================= --}}
        <hr class="inv-dashed-line">

        {{-- ============================= --}}
        {{-- BANK ACCOUNT DETAILS        --}}
        {{-- ============================= --}}
        <div class="inv-bank-section">
            <b>Bank Account Details:</b><br>
            <b>Account holder name:</b> {{ $bankInformation['account_holder'] ?? $bankInformation['account_holder_name'] ?? 'N/A' }}<br>
            <b>Bank:</b> {{ $bankInformation['bank_name'] ?? 'N/A' }}<br>
            <b>Account number:</b> {{ $bankInformation['account_number'] ?? 'N/A' }}<br>
            <b>IFSC code:</b> {{ $bankInformation['ifsc_code'] ?? 'N/A' }}<br>
            @if(!empty($bankInformation['swift_code']))
            <b>Swift code:</b> {{ $bankInformation['swift_code'] }}<br>
            @endif
            @if(!empty($bankInformation['account_holder_address']))
            <b>Account holder address:</b> {{ $bankInformation['account_holder_address'] }}<br>
            @endif
            @if(!empty($bankInformation['bank_address']))
            <b>Bank Address</b> {{ $bankInformation['bank_address'] }}<br>
            @endif
        </div>

        {{-- ============================= --}}
        {{-- DASHED LINE (after bank)     --}}
        {{-- ============================= --}}
        <hr class="inv-dashed-line">

        {{-- ============================= --}}
        {{-- FOOTER                       --}}
        {{-- ============================= --}}
        <div class="inv-footer">
            <b>This is Computer Generated Invoice</b><br><br>
            <a href="https://www.chapter247.com">www.chapter247.com</a><br>
            Office #611-612-613, 6th Floor, Apollo Gold Plaza, Apollo DB City,
            Nipania, Indore, Madhya Pradesh 452010, India
        </div>

    </div><!-- /.invoice-container -->
</main>
@endsection
