<?php

namespace App\Core\Ai;

use App\Core\Tenancy\TenantContext;
use App\Modules\AiHub\Models\TenantAiCredential;

class TenantProviderResolver
{
    public function credentials(?string $provider = null): ?TenantAiCredential
    {
        $tenantId = app(TenantContext::class)->id();
        if (! $tenantId) {
            return null;
        }

        return TenantAiCredential::query()->where('tenant_id', $tenantId)->when($provider, fn ($q) => $q->where('provider', $provider))->where('enabled', true)->first();
    }
}
