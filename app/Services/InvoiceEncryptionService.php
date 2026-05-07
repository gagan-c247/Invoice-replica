<?php

namespace App\Services;

use RuntimeException;

class InvoiceEncryptionService
{
    private string $masterKey;

    public function __construct()
    {
        $encoded = config('invoice_encryption.key');

        if (empty($encoded)) {
            throw new RuntimeException('INVOICE_ENCRYPT_KEY is not set. Run: php artisan invoices:generate-key');
        }

        $key = base64_decode($encoded, true);

        if ($key === false || strlen($key) !== 32) {
            throw new RuntimeException('INVOICE_ENCRYPT_KEY must be a base64-encoded 32-byte key.');
        }

        $this->masterKey = $key;
    }

    /**
     * Encrypt the invoice_number and store in the ref_token column.
     * Uses a key derived from the master key only (no invoice_number needed here).
     */
    public function encryptRef(string $invoiceNumber): string
    {
        $key = hash_hkdf('sha256', $this->masterKey, 32, 'ref-field');
        return $this->aesEncrypt($invoiceNumber, $key);
    }

    /**
     * Decrypt the ref_token column to recover the invoice_number.
     */
    public function decryptRef(string $encryptedRef): string
    {
        $key = hash_hkdf('sha256', $this->masterKey, 32, 'ref-field');
        return $this->aesDecrypt($encryptedRef, $key);
    }

    /**
     * Encrypt a field value using a key derived from master key + invoice_number.
     * Each field gets a unique derived key, so same-value fields produce different ciphertext.
     */
    public function encrypt(string $value, string $field, string $invoiceNumber): string
    {
        $key = hash_hkdf('sha256', $this->masterKey . $invoiceNumber, 32, 'invoice-' . $field);
        return $this->aesEncrypt($value, $key);
    }

    /**
     * Decrypt a field value.
     * Returns the raw value unchanged if it does not carry the enc::v1:: prefix
     * (handles existing plain-text data gracefully).
     */
    public function decrypt(string $encrypted, string $field, string $invoiceNumber): string
    {
        if (!$this->isEncrypted($encrypted)) {
            return $encrypted;
        }

        $key = hash_hkdf('sha256', $this->masterKey . $invoiceNumber, 32, 'invoice-' . $field);
        return $this->aesDecrypt($encrypted, $key);
    }

    /**
     * Returns true when the value was produced by this service.
     */
    public function isEncrypted(string $value): bool
    {
        return str_starts_with($value, 'enc::v1::');
    }

    // -------------------------------------------------------------------------
    // Internal helpers
    // -------------------------------------------------------------------------

    private function aesEncrypt(string $plaintext, string $key): string
    {
        $iv = random_bytes(12);
        $tag = '';

        $ciphertext = openssl_encrypt(
            $plaintext,
            'aes-256-gcm',
            $key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            '',
            16
        );

        if ($ciphertext === false) {
            throw new RuntimeException('Encryption failed: ' . openssl_error_string());
        }

        // Pack: iv(12) | authTag(16) | ciphertext
        return 'enc::v1::' . base64_encode($iv . $tag . $ciphertext);
    }

    private function aesDecrypt(string $encrypted, string $key): string
    {
        if (!str_starts_with($encrypted, 'enc::v1::')) {
            throw new RuntimeException('Invalid encrypted value: missing enc::v1:: prefix.');
        }

        $payload = base64_decode(substr($encrypted, 9), true);

        if ($payload === false || strlen($payload) < 29) {
            throw new RuntimeException('Encrypted payload is malformed.');
        }

        $iv         = substr($payload, 0, 12);
        $tag        = substr($payload, 12, 16);
        $ciphertext = substr($payload, 28);

        $plaintext = openssl_decrypt(
            $ciphertext,
            'aes-256-gcm',
            $key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag
        );

        if ($plaintext === false) {
            throw new RuntimeException('Decryption failed: authentication tag mismatch or wrong key.');
        }

        return $plaintext;
    }
}
