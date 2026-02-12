<?php

require __DIR__ . '/../vendor/autoload.php';

$t0 = microtime(true);

$tempDir = __DIR__ . '/../storage/mpdf';
if (!is_dir($tempDir)) {
    mkdir($tempDir, 0777, true);
}

$mpdf = new \Mpdf\Mpdf(['tempDir' => $tempDir]);
$mpdf->WriteHTML('<h1>Test</h1><p>Hello</p>');
$pdf = $mpdf->Output('', 'S');

echo "bytes=" . strlen($pdf) . PHP_EOL;
echo "ms=" . (int) ((microtime(true) - $t0) * 1000) . PHP_EOL;

