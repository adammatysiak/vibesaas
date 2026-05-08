<?php

namespace App\Core\Webhooks;

class HmacSigner
{
    public function sign(string $payload, string $secret): string
    {
        return hash_hmac('sha256', $payload, $secret);
    }
}
