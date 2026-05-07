<?php

namespace App\Casts;

use App\Services\InvoiceEncryptionService;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class EncryptedJsonCast implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if ($value === null) {
            return null;
        }

        $service = app(InvoiceEncryptionService::class);

        // If not encrypted (legacy plain JSON), decode directly.
        if (!$service->isEncrypted((string) $value)) {
            return json_decode($value, true);
        }

        $invoiceNumber = $this->resolveInvoiceNumber($service, $attributes);
        $json = $service->decrypt((string) $value, $key, $invoiceNumber);

        return json_decode($json, true);
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        $json = is_string($value) ? $value : json_encode($value);

        $service = app(InvoiceEncryptionService::class);
        $invoiceNumber = $this->resolveInvoiceNumber($service, $attributes);

        return $service->encrypt($json, $key, $invoiceNumber);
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
