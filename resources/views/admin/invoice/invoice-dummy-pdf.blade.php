<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice Dummy</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 40px;
            color: #333;
        }

        .header, .section {
            margin-bottom: 20px;
        }

        .title {
            font-size: 22px;
            font-weight: bold;
            text-align: right;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table td {
            padding: 6px 4px;
            vertical-align: top;
        }

        .info-table td {
            border-bottom: 1px solid #eee;
        }

        .label {
            font-weight: bold;
            width: 200px;
        }

        .bank-box {
            border: 1px solid #ccc;
            padding: 12px;
            margin-top: 10px;
        }

        .amount-box {
            text-align: right;
            margin-top: 20px;
            font-size: 16px;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>

<body>

<!-- Header -->
<div class="header">
    <div class="title">INVOICE</div>
</div>

<!-- Invoice Details -->
<div class="section">
    <table class="info-table">
        <tr>
            <td class="label">Client Name</td>
            <td>ABC Technologies Pvt Ltd</td>
        </tr>

        <tr>
            <td class="label">Invoice Number</td>
            <td>INV-2026-001</td>
        </tr>

        <tr>
            <td class="label">Invoice Title</td>
            <td>Monthly Development Services</td>
        </tr>

        <tr>
            <td class="label">Invoice Date</td>
            <td>01 February 2026</td>
        </tr>

        <tr>
            <td class="label">Invoice Month</td>
            <td>January 2026</td>
        </tr>

        <tr>
            <td class="label">Billing Day</td>
            <td>1st of Every Month</td>
        </tr>

        <tr>
            <td class="label">SAC Code</td>
            <td>998314</td>
        </tr>

        <tr>
            <td class="label">Status</td>
            <td>Unpaid</td>
        </tr>
    </table>
</div>

<!-- Amount -->
<div class="amount-box">
    Total Amount: ₹ 75,000.00
</div>

<!-- Amount in Words -->
<div class="section">
    <strong>Amount in Words:</strong><br>
    Seventy Five Thousand Rupees Only
</div>

<!-- Bank Details -->
<div class="section bank-box">
    <strong>Company Bank Details</strong>
    <table>
        <tr>
            <td class="label">Bank Name</td>
            <td>HDFC Bank</td>
        </tr>
        <tr>
            <td class="label">Account Name</td>
            <td>XYZ Software Solutions Pvt Ltd</td>
        </tr>
        <tr>
            <td class="label">Account Number</td>
            <td>123456789012</td>
        </tr>
        <tr>
            <td class="label">IFSC Code</td>
            <td>HDFC0001234</td>
        </tr>
        <tr>
            <td class="label">Branch</td>
            <td>Gurgaon Sector 44</td>
        </tr>
    </table>
</div>

<!-- Footer -->
<div class="footer">
    This is a system-generated invoice. No signature required.
</div>

</body>
</html>
