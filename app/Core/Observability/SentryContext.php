<?php

namespace App\Core\Observability;

use App\Core\Tenancy\TenantContext;

class SentryContext
{
    public function tags(): array
    {
        return ['tenant_id' => app(TenantContext::class)->id()];
    }
}
