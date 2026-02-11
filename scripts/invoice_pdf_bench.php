<?php

// Bench PDF generation for a given invoice ID (CLI).

$invoiceId = (int)($argv[1] ?? 5);

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\File;

$t0 = microtime(true);

$invoice = \App\Models\Invoice::findOrFail($invoiceId);
$tFetch = microtime(true);
        $itemCount = is_array($invoice->invoice_items) ? count($invoice->invoice_items) : 0;

$logoPath = public_path('admin/images/logo/Chapter247LOGO.png');
$logoSrc = null;
if (File::exists($logoPath)) {
    $ext = strtolower(pathinfo($logoPath, PATHINFO_EXTENSION));
    $mime = ($ext === 'jpg' || $ext === 'jpeg') ? 'image/jpeg' : 'image/png';
    $logoSrc = 'data:' . $mime . ';base64,' . base64_encode(File::get($logoPath));
}

$company = [
    'name' => 'Chapter247 Infotech',
    'address' => 'Apollo Gold Plaza',
    "city_state_country" => 'Indore, India',
    'email' => 'info@chapter247.com',
    'logo' => $logoSrc,
];

$snapshot = $invoice->client_snapshot ?? [];
$client = [
    'name'    => $snapshot['name']    ?? null,
    'address' => $snapshot['address'] ?? null,
    'email'   => $snapshot['email']   ?? null,
    'phone'   => $snapshot['phone']   ?? null,
];

$bankInformation = [
    'bank_name' => $invoice->bank_snapshot['bank_name'] ?? null,
    'ifsc_code' => $invoice->bank_snapshot['ifsc_code'] ?? null,
    'account_number' => $invoice->bank_snapshot['account_number'] ?? null,
    'account_holder' => $invoice->bank_snapshot['account_holder_name'] ?? null,
];

$html = view('admin.invoice.pdf.template', compact('invoice', 'company', 'client', 'bankInformation'))->render();
$tRender = microtime(true);

$tempDir = storage_path('mpdf');
if (!File::isDirectory($tempDir)) {
    File::makeDirectory($tempDir, 0775, true);
}

$mpdf = new \Mpdf\Mpdf(['tempDir' => $tempDir]);
$mpdf->WriteHTML($html);
$pdf = $mpdf->Output('', 'S');
$tPdf = microtime(true);

echo "invoice_id={$invoiceId}\n";
echo "item_count=" . $itemCount . "\n";
echo "fetch_ms=" . (int)(($tFetch - $t0) * 1000) . "\n";
echo "render_ms=" . (int)(($tRender - $tFetch) * 1000) . "\n";
echo "mpdf_ms=" . (int)(($tPdf - $tRender) * 1000) . "\n";
echo "total_ms=" . (int)(($tPdf - $t0) * 1000) . "\n";
echo "pdf_bytes=" . strlen($pdf) . "\n";

