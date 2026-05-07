<?php

namespace App\Casts;

use App\Services\InvoiceEncryptionService;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class EncryptedDecimalCast implements CastsAttributes
{
    private int $precision;

    public function __construct(int $precision = 2)
    {
        $this->precision = $precision;
    }

    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        $service = app(InvoiceEncryptionService::class);

        // Legacy plain decimal value — return formatted but unencrypted.
        if (!$service->isEncrypted((string) $value)) {
            return number_format((float) $value, $this->precision, '.', '');
        }

        $invoiceNumber = $this->resolveInvoiceNumber($service, $attributes);
        $decrypted = $service->decrypt((string) $value, $key, $invoiceNumber);

        return number_format((float) $decrypted, $this->precision, '.', '');
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        $formatted = number_format((float) $value, $this->precision, '.', '');

        $service = app(InvoiceEncryptionService::class);
        $invoiceNumber = $this->resolveInvoiceNumber($service, $attributes);

        return $service->encrypt($formatted, $key, $invoiceNumber);
    }

    private function resolveInvoiceNumber(InvoiceEncryptionService $service, array $attributes): string
    {
        if (!empty($attributes['ref_token']) && $service->isEncrypted($attributes['ref_token'])) {
            return $service->decryptRef($attributes['ref_token']);
        }

        if (!empty($attributes['invoice_number'])) {
            return (string) $attributes['invoice_number'];
        }

        throw new RuntimeException('Cannot resolve invoice_number for field-level encryption.');
    }
}
