<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Pending Invoice Sharing Reminder</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f5f5f5; padding:24px; margin:0;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:6px;overflow:hidden;">

        {{-- Header --}}
        <tr>
            <td style="background:#1a56db;padding:24px 28px;">
                <h2 style="margin:0;color:#ffffff;font-size:18px;">Pending Invoice Sharing Reminder</h2>
                @if($clientOrg || $projectName)
                <p style="margin:6px 0 0 0;color:#bfdbfe;font-size:13px;">
                    @if($clientOrg){{ $clientOrg }}@endif
                    @if($clientOrg && $projectName) &mdash; @endif
                    @if($projectName){{ $projectName }}@endif
                </p>
                @endif
            </td>
        </tr>

        {{-- Greeting --}}
        <tr>
            <td style="padding:28px 28px 8px 28px;">
                <p style="margin:0;font-size:15px;color:#111;">Hello Sir,</p>
                <p style="margin:12px 0 0 0;font-size:14px;color:#555;line-height:1.6;">
                    This is a reminder that the following invoice is scheduled to be shared with
                    <strong>{{ $clientOrg ?? $clientName }}</strong> within the next
                    <strong>{{ $daysAhead }} {{ $daysAhead === 1 ? 'day' : 'days' }}</strong>.
                    Please review the invoice details below and ensure it is shared with the client on time.
                </p>
            </td>
        </tr>

        {{-- Invoice Details --}}
        <tr>
            <td style="padding:20px 28px;">
                <table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e5e7eb;border-radius:6px;overflow:hidden;">
                    <tr style="background:#f9fafb;">
                        <td style="padding:10px 16px;font-size:13px;color:#6b7280;font-weight:600;border-bottom:1px solid #e5e7eb;">INVOICE DETAILS</td>
                    </tr>

                    @if($clientOrg)
                    <tr>
                        <td style="padding:12px 16px;border-bottom:1px solid #f3f4f6;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="font-size:13px;color:#6b7280;width:160px;">Client</td>
                                    <td style="font-size:13px;color:#111;font-weight:600;">{{ $clientOrg }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    @endif

                    @if($projectName)
                    <tr>
                        <td style="padding:12px 16px;border-bottom:1px solid #f3f4f6;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="font-size:13px;color:#6b7280;width:160px;">Project</td>
                                    <td style="font-size:13px;color:#111;">{{ $projectName }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    @endif

                    <tr>
                        <td style="padding:12px 16px;border-bottom:1px solid #f3f4f6;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="font-size:13px;color:#6b7280;width:160px;">Invoice Number</td>
                                    <td style="font-size:13px;color:#111;font-weight:600;">#{{ $invoice->invoice_number }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    @if($invoice->invoice_title)
                    <tr>
                        <td style="padding:12px 16px;border-bottom:1px solid #f3f4f6;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="font-size:13px;color:#6b7280;width:160px;">Invoice Title</td>
                                    <td style="font-size:13px;color:#111;">{{ $invoice->invoice_title }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    @endif

                    <tr>
                        <td style="padding:12px 16px;border-bottom:1px solid #f3f4f6;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="font-size:13px;color:#6b7280;width:160px;">Invoice Date</td>
                                    <td style="font-size:13px;color:#111;">{{ $invoice->invoice_date->format('d M Y') }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:12px 16px;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="font-size:13px;color:#6b7280;width:160px;">Amount</td>
                                    <td style="font-size:15px;color:#1a56db;font-weight:700;">
                                        {{ $invoice->currency }} {{ number_format($invoice->total_amount, 2) }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        {{-- Action Message --}}
        <tr>
            <td style="padding:0 28px 24px 28px;">
                <p style="margin:0;font-size:14px;color:#374151;background:#eff6ff;border-left:4px solid #1a56db;padding:12px 16px;border-radius:4px;">
                    Please review and share the invoice with the client before the scheduled submission date.
                </p>
            </td>
        </tr>

        {{-- Footer --}}
        <tr>
            <td style="background:#f9fafb;padding:20px 28px;border-top:1px solid #e5e7eb;text-align:center;">
                <img src="{{ asset('admin/images/logo/Chapter247LOGO.png') }}"
                     alt="Chapter247 Infotech"
                     style="height:40px;width:auto;display:inline-block;" />
                <p style="margin:10px 0 0 0;font-size:12px;color:#9ca3af;">
                    This is an automated reminder. Please do not reply to this email.
                </p>
            </td>
        </tr>

    </table>
</body>
</html>
