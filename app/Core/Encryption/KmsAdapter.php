<?php

namespace App\Core\Encryption;

interface KmsAdapter
{
    /**
     * Return the 32-byte data-encryption key for the given tenant.
     * Adapters can derive deterministically from APP_KEY (default),
     * fetch from AWS KMS / Vault, or load from an HSM.
     */
    public function dek(string $tenantId): string;
}
