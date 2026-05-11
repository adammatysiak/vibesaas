<?php

namespace App\Core\Encryption;

trait EncryptsAttributes
{
    protected function encryptAttribute(?string $value): ?string
    {
        return $value === null ? null : app(EncryptionService::class)->encrypt($value);
    }

    protected function decryptAttribute(?string $value): ?string
    {
        return $value === null ? null : app(EncryptionService::class)->decrypt($value);
    }

    protected function deterministicHash(?string $value): ?string
    {
        return $value === null ? null : app(EncryptionService::class)->deterministicHash($value);
    }
}
