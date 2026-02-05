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
            background: #f5f5f5;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #eee;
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

    </style>
</head>

<body>

<div class="container">

    <!-- Logo -->
    <div class="logo" style="height: 100px; width:150px;">
        @if(!empty($company['logo']))
            <img src="{{ $company['logo'] }}">
        @else
            <h2>Your Logo</h2>
        @endif
    </div>

    <!-- Company & Client -->
    <table>
        <tr>
            <td width="50%">
                <div class="box">
                    <b>FROM :</b><br>

                    <div class="address-block">
                        <b>{{ $company['name'] }}</b><br>
                        {{ $company['address'] }}<br>
                        {{ $company['city_state_country'] }}<br>
                        {{ $company['email'] }}<br>

                        {{ $company['phone'] ?? '' }}<br>
                        {{ $company['gst'] ?? '' }}
                    </div>
                </div>
            </td>

            <td width="50%" style="text-transform: capitalize;">
                <div class="box">
                    <b>TO :</b><br>


                    <div class="address-block">
                        <b>{{ $client['name'] }}</b><br>
                        {{ $client['address'] }}<br>
                        {{ $client['city_state_country'] }}<br>
                        {{ $client['email'] }}<br>

                        {{ $client['phone'] ?? '' }}<br>
                        {{ $client['gst'] ?? '' }}
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Invoice Info -->
    <table class="mt-20">
        <tr>
            <td>
                <b>Invoice No :</b> {{ $invoice->invoice_number }}<br>
                <b>Invoice Date :</b> {{ $invoice->invoice_date->format('d-m-Y') }}
            </td>
            <td class="right">
                <b>SAC Code :</b> {{ $invoice->sac_code }}
            </td>
        </tr>
    </table>

    <!-- Items -->
    <table class="mt-20">
        <thead>
            <tr>
                <th width="75%">Item</th>
                <th width="25%" class="right">Amount ($)</th>
            </tr>
        </thead>

        <tbody>
        @foreach($invoice->invoice_items as $item)
            <tr>
                <td class="item-desc">
                    <b>{{ $item['description'] }}</b>
                </td>

                <td class="right">
                    ${{ number_format($item['amount'], 2) }}
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <!-- Summary -->
    <table class="mt-20 summary">
        <tr>
            <td width="70%"></td>
            <td width="15%">Subtotal</td>
            <td width="15%" class="right">
                ${{ number_format($invoice->subtotal, 2) }}
            </td>
        </tr>

        <?php if($invoice->discount > 0) { ?>
             <tr>
                <td></td>
                <td>Discount (-)</td>
                <td class="right">
                    ${{ number_format($invoice->discount, 2) }}
                </td>
            </tr>
        <?php } ?>
    </table>

    <table class="mt-20 amount-in-words">
         <tr>
            <td></td>
            <td class="bold">Total</td>
            <td class="right bold">
                ${{ number_format($invoice->total_amount) }}
            </td>
        </tr>
          <tr>
            <td></td>
            <td class="bold">Total (In Words)</td>
            <td class="right bold">
                {{ $invoice->amount_in_words }}
            </td>
        </tr>
    </table>

    <!-- Bank Details Added -->
    <table class="mt-20">
        <tr>
            <td width="60%">
                <b>Bank Details</b><br><br>
                Bank Name: {{ $bankInformation['bank_name'] }}<br>
                Account Name: {{ $bankInformation['account_holder'] }}<br>
                Account Number: {{ $bankInformation['account_number'] }}<br>
                IFSC Code: {{ $bankInformation['ifsc_code'] }}<br>
                {{-- Branch: Indore Main Branch<br> --}}
                {{-- SWIFT Code: ABCDINBBXXX --}}
            </td>
            <td width="40%"></td>
        </tr>
    </table>

</div>

</body>
</html>
