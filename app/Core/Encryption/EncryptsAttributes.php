<?php

namespace App\Core\Encryption;

use Illuminate\Support\Facades\Crypt;

trait EncryptsAttributes
{
    protected function encryptAttribute(?string $value): ?string
    {
        return $value === null ? null : Crypt::encryptString($value);
    }

    protected function decryptAttribute(?string $value): ?string
    {
        return $value === null ? null : Crypt::decryptString($value);
    }

    protected function deterministicHash(?string $value): ?string
    {
        return $value === null ? null : hash_hmac('sha256', mb_strtolower($value), config('app.key'));
    }
}
