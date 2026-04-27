<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_title }} - {{ $invoice->invoice_number }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Outfit', Arial, sans-serif;
            font-size: 12px;
            color: #222;
            margin: 0;
            padding: 0;
        }
        a { color: #4F378B; text-decoration: none; }
        .container { width: 100%; }
        .mt-20 { margin-top: 20px; }
        .right { text-align: right; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .item-desc { word-wrap: break-word; white-space: normal; }
    </style>
</head>
<body>
<div class="container">

    {{-- ============================= --}}
    {{-- HEADER: Logo + Company Info  --}}
    {{-- ============================= --}}
    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
        <tr>
            <td width="60%" style="border:none; padding:0; vertical-align:top;"></td>
            <td width="40%" align="right" style="border:none; padding:0; vertical-align:top;">
                <img src="{{ $company['logo'] }}" style="max-height:55px; max-width:100px;"><br>
                <span style="font-size:11px; line-height:1.8; display:block; margin-top:6px;">
                    Email ID: <a href="mailto:{{ $company['email'] ?? '' }}" style="color:#4F378B;">{{ $company['email'] ?? '' }}</a><br>
                    <a href="{{ 'https://'.$company['url'] ?? '#' }}" style="color:#4F378B;">{{ $company['url'] ?? '' }}</a>
                </span>
            </td>
        </tr>
    </table>

    {{-- ============================= --}}
    {{-- INVOICE TITLE (Centered, Bold, Underlined) --}}
    {{-- ============================= --}}
    <div style="text-align:center; font-size:18px; font-weight:bold; text-decoration:underline; margin:18px 0 14px 0;">
        {{ $invoice->invoice_title }}
    </div>

    {{-- ============================= --}}
    {{-- INFO SECTION: Two-column     --}}
    {{-- ============================= --}}
    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
        <tr>
            <td width="60%" style="border:none; padding:3px 0; vertical-align:top; line-height:1.8;">
                Date: {{ $invoice->invoice_date->format('d.m.Y') }}<br>
                Invoice to: {{ $invoice->client_snapshot['organization_name'] ?? 'N/A' }}<br>
                {!! isset($invoice->client_snapshot['address']) && !empty($invoice->client_snapshot['address'])
                    ? 'Address: '.$invoice->client_snapshot['address'].'<br>'
                    : '' !!}
            </td>
            <td width="40%" style="border:none; padding:3px 0; vertical-align:top; line-height:1.8;">
                SAC Code: {{ $invoice->sac_code ?? 'N/A' }}<br>
                Business #: {{ $company['gst_number'] ?? 'N/A' }}<br>
                Invoice #: {{ $invoice->invoice_number }}
            </td>
        </tr>
    </table>

    {{-- ============================= --}}
    {{-- LINE ITEMS TABLE             --}}
    {{-- ============================= --}}
    @php $items = $invoice->invoice_items; @endphp

    <table width="100%" cellpadding="0" cellspacing="0"
           style="margin-top:20px; border:1px solid #dddddd; border-collapse:collapse;">
        <thead>
            <tr>
                <th width="10%"
                    style="background:#767676; color:#fff; font-weight:bold; padding:9px 10px;
                           border:1px solid #dddddd; text-align:center;">
                    S.NO
                </th>
                <th width="65%"
                    style="background:#767676; color:#fff; font-weight:bold; padding:9px 10px;
                           border:1px solid #dddddd; text-align:center;">
                    Description
                </th>
                <th width="25%"
                    style="background:#767676; color:#fff; font-weight:bold; padding:9px 10px;
                           border:1px solid #dddddd; text-align:right;">
                    Amount (USD)
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <td style="text-align:center; border:1px solid #ccc; padding:9px 10px; vertical-align:middle;">
                        {!! $loop->count == 1 ? '<br>' : '' !!}
                        {{ $loop->iteration }}
                    </td>
                    <td class="item-desc"
                        style="border:1px solid #ccc; padding:9px 10px; vertical-align:middle;">
                        @if($loop->count == 1 && Str::length(strip_tags($item['description'])) <= 100)
                            {!! $item['description'] !!}<br>
                        @else
                            {!! $item['description'] !!}
                        @endif
                    </td>
                    <td style="text-align:right; border:1px solid #ccc; padding:9px 10px; vertical-align:middle;">
                        {!! $loop->count == 1 ? '<br>' : '' !!}
                        ${{ number_format($item['amount'], 2) }}
                    </td>
                </tr>
            @endforeach

            {{-- Show Subtotal + Discount rows only when discount applies --}}
            @if($invoice->discount > 0)
            <tr>
                <td style="border:none;border-bottom:none; padding:6px 10px;"></td>
                <td style="text-align:right; font-weight:bold; border:1px solid #ccc; padding:6px 10px;">Subtotal</td>
                <td style="text-align:right; border:1px solid #ccc; padding:6px 10px;">
                    ${{ number_format($invoice->subtotal, 2) }}
                </td>
            </tr>
            <tr>
                <td style="border:none; padding:6px 10px;"></td>
                <td style="text-align:right; font-weight:bold; border:1px solid #ccc; padding:6px 10px;">Discount</td>
                <td style="text-align:right; border:1px solid #ccc; padding:6px 10px;">
                    -${{ number_format($invoice->discount, 2) }}
                </td>
            </tr>
            @endif

            {{-- Total row --}}
            <tr>
                <td style="border:none; padding:6px 10px;"></td>
                <td style="text-align:right; font-weight:bold; border:1px solid #ccc; padding:6px 10px;">
                    The total amount
                </td>
                <td style="text-align:right; font-weight:bold; border:1px solid #ccc; padding:6px 10px;">
                    ${{ number_format($invoice->total_amount, 2) }}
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
                <b>{{ $invoice->amount_in_words ?? '' }}{!! str_contains($invoice->amount_in_words ?? '', 'excluding transaction charges') ? '' : ' (excluding transaction charges)' !!}</b>
            </td>
        </tr>
    </table>

    {{-- ============================= --}}
    {{-- DASHED LINE                  --}}
    {{-- ============================= --}}
    <table width="100%" cellpadding="0" cellspacing="0" style="margin:12px 0; border-collapse:collapse;">
        <tr>
            <td style="border:none; border-top:1px dashed #777; padding:0; font-size:1px; line-height:1px;">&nbsp;</td>
        </tr>
    </table>

    {{-- ============================= --}}
    {{-- BANK ACCOUNT DETAILS        --}}
    {{-- ============================= --}}
    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse; margin-top:4px;">
        <tr>
            <td width="100%" style="border:none; padding:0; line-height:1.9; font-size:12px; vertical-align:top;">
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
            </td>
        </tr>
    </table>

    {{-- ============================= --}}
    {{-- DASHED LINE (after bank)     --}}
    {{-- ============================= --}}
    <table width="100%" cellpadding="0" cellspacing="0" style="margin:12px 0; border-collapse:collapse;">
        <tr>
            <td style="border:none; border-top:1px dashed #777; padding:0; font-size:1px; line-height:1px;">&nbsp;</td>
        </tr>
    </table>

    {{-- ============================= --}}
    {{-- PAGE FOOTER                  --}}
    {{-- ============================= --}}
    <htmlpagefooter name="invoiceFooter">
        <div style="text-align:center; font-size:11px; margin-top:6px;">
            <b>This is Computer Generated Invoice</b><br><br>
            <a href="https://www.chapter247.com" style="color:#4F378B; text-decoration:none;">www.chapter247.com</a><br>
            Office #611-612-613, 6th Floor, Apollo Gold Plaza, Apollo DB City,
            Nipania, Indore, Madhya Pradesh 452010, India
        </div>
    </htmlpagefooter>

    <sethtmlpagefooter name="invoiceFooter" value="on" />

</div>
</body>
</html>
