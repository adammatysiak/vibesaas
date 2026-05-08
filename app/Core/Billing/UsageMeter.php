<?php

namespace App\Core\Billing;

use App\Core\Tenancy\TenantContext;
use App\Modules\Billing\Models\UsageEvent;

class UsageMeter
{
    public function record(string $meter, float|int $quantity = 1, array $metadata = []): UsageEvent
    {
        return UsageEvent::query()->create([
            'tenant_id' => app(TenantContext::class)->require()->getKey(),
            'meter' => $meter,
            'quantity' => $quantity,
            'metadata' => $metadata,
        ]);
    }
}
