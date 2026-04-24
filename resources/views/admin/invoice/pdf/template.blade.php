<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #333;
        }

        .container {
            width: 100%;
        }

        .logo {
            margin-bottom: 20px;
        }

        .logo img {
            max-height: 60px;
            max-width: 220px;
        }

        .box {
            /*border: 1px solid #ddd;*/
            padding: 12px;
            min-height: 80px;
        }

        .address-block {
            white-space: normal;
            word-wrap: break-word;
            line-height: 1.5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            border-bottom: 1px solid #ccc;
            padding: 8px;
            background: #9284b3;
            color: #fff;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #dddddd;
            vertical-align: top;
        }

        tr {
            page-break-inside: avoid;
        }

        .right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .mt-20 {
            margin-top: 20px;
        }

        .summary td {
            border: none;
            padding: 6px;
        }

        .summary tr {
            page-break-inside: avoid;
        }

        .item-desc {
            word-wrap: break-word;
            white-space: normal;
        }

        .footer-space {
            margin-top: 25px;
        }

        .amount-in-words {
            background: #f5f5f5cc
        }

        tbody {
            border-color: #fff;
        }

        .td-class {
            border: 1px solid #fff;
        }

        .center {
            text-align: center;
        }

        .font-15 {
            font-size: 17px !important;
        }

        .bottom-border {
            border-bottom: 1px solid #ddd !important;
        }

    </style>
</head>

<body>

<div class="container">


    <table width="100%" cellpadding="0" cellspacing="0">
        <tr class="td-class">
            <td width="60%">
            </td>
            <td width="40%" align="right">
                <img src="{{ $company['logo'] }}" style="width: 120px;"><br><br>
                <a href="{{ 'https://'.$company['url'] ?? '#' }}" style="color: #9284b3; text-decoration: none;">{{ $company['url'] ?? '' }}</a><br>
                {{ $company['email'] ?? '' }}
            </td>
        </tr>
    </table>

    <h2 style="text-align:center;"> {{ $invoice->invoice_title }}</h2>

    <table width="100%" cellpadding="5" cellspacing="0">
        <tr class="td-class">
            <td width="60%">
                <strong>Date :</strong> {{ $invoice->invoice_date->format('d.m.Y') }}<br>
                <strong>Invoice To : {{ $invoice->client_snapshot['organization_name'] ?? 'N/A' }}</strong><br>
                {!! isset($invoice->client_snapshot['address']) && !empty($invoice->client_snapshot['address']) ?  '<b>Address :</b> '. $invoice->client_snapshot['address'].'<br>' : '' !!}
                {{-- {!! isset($invoice->client_snapshot['email']) && !empty($invoice->client_snapshot['email']) ?  '<b>Email :</b> '. $invoice->client_snapshot['email'].'<br>' : '' !!}
                {!! isset($invoice->client_snapshot['phone']) && !empty($invoice->client_snapshot['phone']) ?  '<b>Phone :</b> '. $invoice->client_snapshot['phone'].'<br>' : '' !!} --}}
                {{-- @if($invoice->billable_date)
                    <br>
                    <strong>Billable Date :</strong> {{ $invoice->billable_date->format('d.m.Y') }}
                @endif --}}
            </td>
            <td width="40%">
                <strong>Business# :</strong> {{ $company['gst_number'] ?? 'N/A' }}<br>
                <strong>SAC Code :</strong> {{ $invoice->sac_code ?? 'N/A' }}<br>
                <strong>Invoice# :</strong> {{ $invoice->invoice_number }}
            </td>
        </tr>
    </table>

    <!-- Items -->
    @php
        $items = $invoice->invoice_items;
        $rowCount = count($items);
        $minRows = 5; // adjust based on your design
    @endphp

    <table class="mt-20" style="border-collapse: collapse;" cellpadding="8" width="100%">
        <thead>
            <tr>
                <th width="10%" class="center">S.No</th>
                <th width="65%">Description</th>
                <th width="25%" class="right">Amount (USD)</th>
            </tr>
        </thead>

        <tbody>
            @foreach($items as $item)
                <tr style="border:1px solid #dddddd;">
                    <td class="center" style="vertical-align: middle;">
                        {!! $loop->count == 1 ? '<br><br>' : '' !!}
                        {{ $loop->iteration }}
                    </td>
                    <td class="item-desc" style="vertical-align: middle;">
                        @if(Str::length($item['description']) > 100)
                            {!! $item['description'] !!}
                        @elseif( $loop->count == 1 && Str::length($item['description']) <= 100)
                        <span class="d-none"><br><br></span>
                            {!! ($item['description']) !!} <span class="d-none"><br><br></span>
                        @else
                            {!! ($item['description']) !!}
                        @endif
                        {{-- {!! Str::length($item['description']) !!} --}}
                    </td>
                    <td class="right" style="vertical-align: middle;">
                        {!! $loop->count == 1 ? '<br><br>' : '' !!}
                        ${{ number_format($item['amount'], 2) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <!-- Summary -->
    <table class="summary">
        <tr class="font-15" style="border:1px solid #dddddd; border-top: none;">
            <td width="20%"></td>
            <td width="50%" class="center font-15 bottom-border" style="border-bottom: 1px solid #dddddd;">Subtotal (USD)</td>
            <td width="30%" class="right font-15 bottom-border" style="border-bottom: 1px solid #dddddd;">
                ${{ number_format($invoice->subtotal, 2) }}
            </td>
        </tr>

        <?php if($invoice->discount > 0) { ?>
             <tr class="font-15" style="border:1px solid #dddddd; border-top: none;">
                <td width="20%"></td>
                <td width="50%" class="center font-15 bottom-border" style="border-bottom: 1px solid #dddddd;">Discount (USD)</td>
                <td class="right font-15 bottom-border" style="border-bottom: 1px solid #dddddd;">
                     {{ '$'.number_format($invoice->discount, 2) }}
                </td>
            </tr>
        <?php } ?>
        <tr class="font-15" style="border:1px solid #dddddd; border-top: none;">
            <td width="65%"></td>
            <td width="5%" class="bold center font-15">Total (USD)</td>
            <td width="30%" class="right bold font-15">
                ${{ number_format($invoice->total_amount) }}
            </td>
        </tr>
    </table>

    <table class="mt-20">
          <tr {{--class="amount-in-words"--}}>
            {{-- <td></td> --}}
            {{-- <td class="bold">Total (In Words)</td> --}}
            <td>
                The total amount in words:
                <b>{{--!! wordwrap($invoice->amount_in_words,70,'<br>',true) !!--}}
                    {{ $invoice->amount_in_words ?? '' }}
                {!! str_contains($invoice->amount_in_words ?? '', 'excluding transaction charges') ? '' : ' (excluding transaction charges)' !!} </b>
            </td>
        </tr>
    </table>

    <!-- Bank Account Details -->
    <table class="mt-20">
        <tr class="td-class">
            <td width="80%">
                <b>Bank Account Details</b><br><br>
                <b>Account Holder Name : </b> {{ $bankInformation['account_holder'] ?? $bankInformation['account_holder_name'] ?? 'N/A' }}<br>
                <b>Bank : </b> {{ $bankInformation['bank_name'] ?? 'N/A' }}<br>
                <b>Account Number : </b> {{ $bankInformation['account_number'] ?? 'N/A' }}<br>
                <b>IFSC Code : </b> {{ $bankInformation['ifsc_code'] ?? 'N/A' }}<br>
                @if(!empty($bankInformation['swift_code']))
                <b>Swift Code : </b>{{ $bankInformation['swift_code'] }}<br>
                @endif
                @if(!empty($bankInformation['account_holder_address']))
                <b>Account Holder Address : </b>{{ $bankInformation['account_holder_address'] }}<br>
                @endif
                @if(!empty($bankInformation['bank_address']))
                <b>Bank Address : </b>{{ $bankInformation['bank_address'] }}<br>
                @endif
            </td>
            <td width="20%"></td>
        </tr>
    </table>

    <htmlpagefooter name="invoiceFooter">
        <div style="text-align:center; font-size:11px;">
            <hr style="border-top:1px dotted #000;">
            <b><u>This is Computer Generated Invoice</u></b><br><br>
            <a href="https://www.chapter247.com" style="text-decoration: none;">www.chapter247.com</a><br>
            Office #611-612-613, 6th Floor, Apollo Gold Plaza, Apollo DB City,
            Nipania, Indore, Madhya Pradesh 452010, India
        </div>
    </htmlpagefooter>

    <sethtmlpagefooter name="invoiceFooter" value="on" />

</div>

</body>
</html>
