<?php

namespace App\Core\Events;

class DomainEventDispatched
{
    public function __construct(
        public readonly string $type,
        public readonly array $payload,
        public readonly ?string $tenantId,
    ) {}
}
