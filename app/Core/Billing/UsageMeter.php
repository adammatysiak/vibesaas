<?php

namespace App\Core\Billing;

use App\Core\Tenancy\TenantContext;
use App\Modules\Billing\Models\UsageEvent;

class UsageMeter
{
    /**
     * @param  array<string,mixed>  $metadata
     */
    public function record(string $meter, float|int $quantity = 1, array $metadata = []): ?UsageEvent
    {
        $tenantId = app(TenantContext::class)->id() ?? auth()->user()?->tenant_id;
        if ($tenantId === null) {
            return null;
        }

        return UsageEvent::query()->create([
            'tenant_id' => $tenantId,
            'meter' => $meter,
            'quantity' => $quantity,
            'metadata' => $metadata,
        ]);
    }
}
