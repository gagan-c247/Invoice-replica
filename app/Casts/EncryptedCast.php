<?php

namespace App\Casts;

use App\Services\InvoiceEncryptionService;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class EncryptedCast implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        $service = app(InvoiceEncryptionService::class);

        if (!$service->isEncrypted((string) $value)) {
            return (string) $value;
        }

        $invoiceNumber = $this->resolveInvoiceNumber($service, $attributes);

        return $service->decrypt((string) $value, $key, $invoiceNumber);
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        $service = app(InvoiceEncryptionService::class);
        $invoiceNumber = $this->resolveInvoiceNumber($service, $attributes);

        return $service->encrypt((string) $value, $key, $invoiceNumber);
    }

    private function resolveInvoiceNumber(InvoiceEncryptionService $service, array $attributes): string
    {
        // If ref_token is present and encrypted, decode it to get the invoice_number.
        if (!empty($attributes['ref_token']) && $service->isEncrypted($attributes['ref_token'])) {
            return $service->decryptRef($attributes['ref_token']);
        }

        // Fall back to plain invoice_number attribute (available during create before ref_token is set).
        if (!empty($attributes['invoice_number'])) {
            return (string) $attributes['invoice_number'];
        }

        throw new RuntimeException('Cannot resolve invoice_number for field-level encryption. Ensure invoice_number is set before encrypting fields.');
    }
}
