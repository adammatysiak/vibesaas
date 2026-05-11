<?php

namespace App\Core\Encryption;

use RuntimeException;

/**
 * Default KMS adapter for local + small deployments: deterministically derives a per-tenant
 * 32-byte DEK from APP_KEY + tenant id via HKDF (SHA-256). Suitable for dev. Production
 * deployments should bind a real KMS-backed adapter (AWS KMS, Vault, HSM) in the container.
 */
class DerivedKeyKmsAdapter implements KmsAdapter
{
    public function __construct(private readonly string $appKey) {}

    public function dek(string $tenantId): string
    {
        if ($this->appKey === '') {
            throw new RuntimeException('APP_KEY is required for DerivedKeyKmsAdapter.');
        }

        $material = str_starts_with($this->appKey, 'base64:')
            ? base64_decode(substr($this->appKey, 7), true) ?: $this->appKey
            : $this->appKey;

        return hash_hkdf('sha256', $material, 32, 'vibesaas:dek:v1', $tenantId);
    }
}
