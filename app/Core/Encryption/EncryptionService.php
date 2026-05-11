<?php

namespace App\Core\Encryption;

use App\Core\Tenancy\TenantContext;
use RuntimeException;

/**
 * AES-256-GCM encryption keyed by the current tenant's DEK.
 *
 * Ciphertext layout: base64( version || nonce(12) || tag(16) || ciphertext ).
 * The version byte (0x01) lets us rotate algorithms without breaking existing rows.
 */
class EncryptionService
{
    private const VERSION = "\x01";

    private const CIPHER = 'aes-256-gcm';

    public function __construct(
        private readonly KmsAdapter $kms,
        private readonly TenantContext $tenants,
    ) {}

    public function encrypt(string $plaintext, ?string $tenantId = null): string
    {
        $key = $this->kms->dek($this->tenantId($tenantId));
        $nonce = random_bytes(12);
        $tag = '';

        $ciphertext = openssl_encrypt($plaintext, self::CIPHER, $key, OPENSSL_RAW_DATA, $nonce, $tag);
        if ($ciphertext === false) {
            throw new RuntimeException('AES-GCM encryption failed.');
        }

        return base64_encode(self::VERSION.$nonce.$tag.$ciphertext);
    }

    public function decrypt(string $ciphertext, ?string $tenantId = null): string
    {
        $raw = base64_decode($ciphertext, true);
        if ($raw === false || strlen($raw) < 1 + 12 + 16) {
            throw new RuntimeException('Malformed ciphertext.');
        }

        $version = $raw[0];
        if ($version !== self::VERSION) {
            throw new RuntimeException('Unsupported ciphertext version.');
        }

        $nonce = substr($raw, 1, 12);
        $tag = substr($raw, 13, 16);
        $body = substr($raw, 29);

        $key = $this->kms->dek($this->tenantId($tenantId));
        $plaintext = openssl_decrypt($body, self::CIPHER, $key, OPENSSL_RAW_DATA, $nonce, $tag);
        if ($plaintext === false) {
            throw new RuntimeException('AES-GCM decryption failed (wrong tenant key or tampered ciphertext).');
        }

        return $plaintext;
    }

    public function deterministicHash(string $value, ?string $tenantId = null): string
    {
        return hash_hmac('sha256', mb_strtolower($value), $this->kms->dek($this->tenantId($tenantId)));
    }

    private function tenantId(?string $explicit): string
    {
        $id = $explicit ?? $this->tenants->id();
        if ($id === null) {
            throw new RuntimeException('EncryptionService requires a tenant context.');
        }

        return $id;
    }
}
