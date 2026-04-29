<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_title }} - {{ $invoice->invoice_number }}</title>
    <style>
        @page { margin: 16mm 14mm 20mm 14mm; }
        * { box-sizing: border-box; }

        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }

        a { color: #4F378B; text-decoration: none; }

        .container { width: 100%; }

        .h1{
            font-size: 18px;
            font-weight: 800;
            margin: 0;
            line-height: 1.2;
        }
        .muted{ color: #6b7280; }
        .small{ font-size: 11px; }
        .mono{ font-family: DejaVu Sans Mono, Consolas, monospace; }
        .nowrap{ white-space: nowrap; }
        .right{ text-align:right; }
        .center{ text-align:center; }

        .divider{
            height: 1px;
            background: #e5e7eb;
            margin: 12px 0;
        }

        .pill{
            display: inline-block;
            padding: 3px 8px;
            border-radius: 999px;
            background: #ede9fe;
            color: #4F378B;
            font-weight: 700;
            font-size: 11px;
        }

        .card{
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 10px 12px;
        }

        .meta-table{ width: 100%; border-collapse: collapse; }
        .meta-table td{ padding: 2px 0; vertical-align: top; }
        .meta-key{ color: #6b7280; width: 120px; }

        .items-table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
            border: 1px solid #d9d9d9;
            table-layout: fixed;
        }
        .items-table th{
            background: #4F378B;
            color: #fff;
            font-weight: 800;
            padding: 9px 10px;
            border: 1px solid #d9d9d9;
            font-size: 11px;
            letter-spacing: .4px;
            text-transform: uppercase;
        }
        .items-table td{
            padding: 9px 10px;
            border: 1px solid #d9d9d9;
            vertical-align: top;
        }
        .item-desc{
            word-wrap: break-word;
            white-space: normal;
            overflow-wrap: break-word;
        }
        .items-table .num{ text-align: right; }
        .items-table .idx{ text-align: center; width: 44px; }

        .totals-table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
        }
        .totals-table td{
            padding: 7px 10px;
            border: 1px solid #e5e7eb;
        }
        .totals-table .label{ text-align: right; font-weight: 800; color: #111827; }
        .totals-table .value{ text-align: right; font-weight: 800; }
        .totals-table .no-border{
            border: none !important;
            padding: 0 !important;
        }
        .total-row td{
            background: #ede9fe;
            border-color: #dcd7ff;
        }

        .section-title{
            font-size: 12px;
            font-weight: 900;
            color: #4F378B;
            margin: 0 0 6px 0;
            text-transform: uppercase;
            letter-spacing: .35px;
        }

        /* Keep original template structure, polish only */
        .invoice-title{
            text-align:center;
            font-size:20px;
            font-weight:800;
            text-decoration: underline;
            margin: 16px 0 12px 0;
            color: #111;
            letter-spacing: .2px;
        }

        .info-td{
            border:none;
            padding: 2px 0;
            vertical-align: top;
            line-height: 1.7;
        }

        .address-block{
            display:block;
            max-width: 360px;
            word-wrap: break-word;
            white-space: normal;
        }

        .dashed {
            /* mPDF can be picky with <hr> styles; force explicit border props */
            border: 0 !important;
            border-top-style: dashed !important;
            border-top-width: 1px !important;
            border-top-color: #e5e7eb !important; /* match table border */
            width: 100% !important;
            margin: 22px 0 12px 0 !important; /* more top spacing, no left/right inset */
            height: 0 !important;
            display: block;
        }

         .border-top {
            /* mPDF can be picky with <hr> styles; force explicit border props */
            border-top: 1px solid #e5e7eb !important; /* match table border */
            margin: 16px 0 !important; /* more top spacing, no left/right inset */
        }

        .bank-block{
            line-height: 1.85;
            font-size: 12px;
        }
    </style>
</head>
<body>
<div class="container">

    @php
        $currency = $invoice->currency ?: 'USD';
        $currencySymbols = [
            'USD' => '$',
            'INR' => '₹',
            'EUR' => '€',
            'GBP' => '£',
            'AUD' => 'A$',
            'CAD' => 'C$',
            'SGD' => 'S$',
            'AED' => 'د.إ',
        ];
        $currencySymbol = $currencySymbols[strtoupper($currency)] ?? '';

        $companyUrlText = $company['url'] ?? '';
        $companyUrlHref = !empty($companyUrlText) ? ('https://' . ltrim($companyUrlText, '/')) : '#';
        $companyUrlDisplay = preg_replace('/^www\./i', '', (string) $companyUrlText);

        $invoiceDate = !empty($invoice->invoice_date)
            ? \Carbon\Carbon::parse($invoice->invoice_date)->format('m.d.Y')
            : '';

        $items = $invoice->invoice_items ?? [];
        $isSingleItem = is_array($items) && count($items) === 1;
    @endphp

    {{-- ============================= --}}
    {{-- HEADER: Logo + Company Info  --}}
    {{-- ============================= --}}
    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
        <tr>
            <td width="60%" style="border:none; padding:0; vertical-align:top;"></td>
            <td width="40%" align="right" style="border:none; padding:0; vertical-align:top;">
                @if(!empty($company['logo']))
                    <img src="{{ $company['logo'] }}" alt="{{ $company['name'] ?? 'Company logo' }}" style="max-height:28px; max-width:70px;"><br>
                @endif
                <br>
                <div class="company-block">
                    @if(!empty($company['email']))
                        <a href="mailto:{{ $company['email'] }}">{{ $company['email'] }}</a><br>
                    @endif
                    @if(!empty($companyUrlText))
                        <a href="{{ $companyUrlHref }}">{{ $companyUrlDisplay }}</a>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    {{-- ============================= --}}
    {{-- INVOICE TITLE               --}}
    {{-- ============================= --}}
    <div class="invoice-title">
        {{ $invoice->invoice_title }}
    </div>

    {{-- ============================= --}}
    {{-- INFO SECTION: Two-column     --}}
    {{-- ============================= --}}
    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
        <tr>
            <td width="60%" class="info-td">
                <span class="bold">Date:</span> {{ $invoiceDate }}<br>
                <span class="bold">Invoice to:</span> {{ $invoice->client_snapshot['organization_name'] ?? 'N/A' }}<br>
                {!! isset($invoice->client_snapshot['address']) && !empty($invoice->client_snapshot['address'])
                    ? '<span class="bold">Address:</span> <span class="address-block">'.$invoice->client_snapshot['address'].'</span>'
                    : '' !!}
            </td>
            <td width="40%" class="info-td">
                <span class="bold">SAC Code:</span> {{ $invoice->sac_code ?? 'N/A' }}<br>
                <span class="bold">Business #:</span> {{ $company['gst_number'] ?? 'N/A' }}<br>
                <span class="bold">Invoice #:</span> {{ $invoice->invoice_number }}
            </td>
        </tr>
    </table>

    {{-- ============================= --}}
    {{-- LINE ITEMS TABLE             --}}
    {{-- ============================= --}}
    <table width="100%" cellpadding="0" cellspacing="0" class="items-table">
        <thead>
            <tr>
                <th width="10%">S.NO</th>
                <th width="65%">Description</th>
                <th width="25%" style="text-align:right;">Amount ({{ strtoupper($currency) }})</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <td style="text-align:center;">{{ $loop->iteration }}</td>
                    <td class="item-desc">
                        {!! $item['description'] ?? '' !!}
                        @if($isSingleItem)
                            <br><br>
                        @endif
                    </td>
                    <td style="text-align:right;">
                        {{ $currencySymbol }}{{ number_format((float) ($item['amount'] ?? 0), 2) }}
                        @if($isSingleItem)
                            <br><br>
                        @endif
                    </td>
                </tr>
            @endforeach

            @if((float) ($invoice->discount ?? 0) > 0)
            <tr>
                <td style="border:none; padding:6px 10px;"></td>
                <td style="text-align:right; font-weight:bold; padding:6px 10px;">Subtotal</td>
                <td style="text-align:right; padding:6px 10px;">
                    {{ $currencySymbol }}{{ number_format((float) ($invoice->subtotal ?? 0), 2) }}
                </td>
            </tr>
            <tr>
                <td style="border:none; padding:6px 10px;"></td>
                <td style="text-align:right; font-weight:bold; padding:6px 10px;">Discount</td>
                <td style="text-align:right; padding:6px 10px;">
                    -{{ $currencySymbol }}{{ number_format((float) ($invoice->discount ?? 0), 2) }}
                </td>
            </tr>
            @endif

            <tr>
                <td style="border:none; padding:6px 10px;"></td>
                <td class="total-row-label" style="text-align:right; padding:6px 10px; font-weight:bold; font-size:13px;">
                    Total Amount
                </td>
                <td class="total-row-value" style="text-align:right; padding:6px 10px; font-weight:bold; font-size:13px;">
                    {{ $currencySymbol }}{{ number_format((float) round((float) ($invoice->total_amount ?? 0), 0), 0) }}
                </td>
            </tr>
        </tbody>
    </table>

    {{-- ============================= --}}
    {{-- AMOUNT IN WORDS             --}}
    {{-- ============================= --}}
    <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:12px; border-collapse:collapse;">
        <tr>
            <td style="border:none; padding:0; font-size:12px; line-height:1.6;">
                The total amount in words:
                <b>
                    {{ $invoice->amount_in_words ?? '' }}
                    @if(!empty($invoice->amount_in_words) && !\Illuminate\Support\Str::contains($invoice->amount_in_words, 'excluding transaction charges'))
                        (excluding transaction charges)
                    @endif
                </b>
            </td>
        </tr>
    </table>

    <div class="border-top"></div>

    {{-- ============================= --}}
    {{-- BANK ACCOUNT DETAILS        --}}
    {{-- ============================= --}}
    <div class="bank-block">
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
            <b>Bank Address:</b> {{ $bankInformation['bank_address'] }}<br>
        @endif
    </div>

    {{-- <hr class="dashed"> --}}
    <div class="border-top"></div>

    {{-- Footer (mPDF) --}}
    <htmlpagefooter name="invoiceFooter">
        <div style="text-align:center; font-size:11px; color:#6b7280; margin-top:6px; line-height:1.5; border-top:1px solid #e5e7eb; padding-top:8px;">
            <b style="color:#111827;">This is a computer generated invoice.</b>
            @if(!empty($companyUrlText))
                <br><a href="{{ $companyUrlHref ?? '#' }}" style="color:#4F378B; text-decoration:none;">{{ $companyUrlText }}</a>
            @endif
            @if(!empty($companyAddress) || !empty($companyCity))
                <br>{{ trim(($companyAddress ? $companyAddress : '') . ($companyAddress && $companyCity ? ', ' : '') . ($companyCity ? $companyCity : '')) }}
            @endif
        </div>
    </htmlpagefooter>

    <sethtmlpagefooter name="invoiceFooter" value="on" />

</div>
</body>
</html>
